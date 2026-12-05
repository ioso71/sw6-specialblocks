<?php declare(strict_types=1);

namespace SpecialBlocks\Service;

use Psr\Log\LoggerInterface;
use Twig\Environment;
use Twig\Extension\SandboxExtension;
use Twig\Loader\ArrayLoader;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityPolicyInterface;

/**
 * Rendert vom Admin eingegebene HTML/Twig-Snippets (special-code-Element).
 *
 * Läuft in einer eigenen, dauerhaft sandboxed Twig-Environment (nicht der App-weiten
 * Environment), mit fester Allowlist für Tags/Filter/Funktionen. Objekt-Property-/
 * Methodenzugriff bleibt bewusst erlaubt, damit "Zugriff auf alle Shopware-Variablen
 * (page, context, etc.)" – wie im Admin-UI beworben – weiter funktioniert. Das Feature
 * bleibt dadurch ein vertrauenswürdiges Admin-Feature (vergleichbar mit einem
 * "Custom Code"-Widget), die Sandbox verhindert aber Missbrauch von Twig-Konstrukten
 * außerhalb des Anwendungsfalls (z. B. {% include %} beliebiger Templates, {{ dump() }},
 * unerwartete Funktionsaufrufe) – keine vollständige Isolation gegen einen bösartigen
 * CMS-Editor. Das Code-Element ist ausdrücklich Administratoren vorbehalten.
 *
 * Hinweis: Shopware-spezifische Twig-Funktionen/-Filter (z. B. seoUrl, asset) sind in
 * dieser isolierten Environment nicht verfügbar, nur Twigs Core-Funktionen/-Filter.
 */
class TwigStringCompiler
{
    private Environment $sandboxedTwig;
    private LoggerInterface $logger;

    private const ALLOWED_TAGS = ['if', 'for', 'set', 'block', 'filter', 'apply', 'spaceless', 'verbatim'];

    private const ALLOWED_FILTERS = [
        'escape', 'e', 'raw', 'upper', 'lower', 'capitalize', 'title', 'trim',
        'length', 'default', 'date', 'number_format', 'round', 'abs', 'first',
        'last', 'join', 'split', 'slice', 'replace', 'format', 'nl2br', 'striptags',
        'merge', 'keys', 'json_encode',
    ];

    private const ALLOWED_FUNCTIONS = ['range', 'min', 'max', 'date'];

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
        $this->sandboxedTwig = new Environment(new ArrayLoader());
        $this->sandboxedTwig->addExtension(new SandboxExtension($this->createPolicy(), true));
    }

    public function render(string $template, array $context = []): string
    {
        try {
            return $this->sandboxedTwig->createTemplate($template)->render($context);
        } catch (SecurityError $exception) {
            $this->logger->warning('SpecialBlocks: Twig-Sandbox hat nicht erlaubtes Konstrukt blockiert', [
                'message' => $exception->getMessage(),
            ]);

            return $template;
        } catch (\Throwable $exception) {
            $this->logger->warning('SpecialBlocks: Twig string rendering failed', [
                'message' => $exception->getMessage(),
            ]);

            return $template;
        }
    }

    private function createPolicy(): SecurityPolicyInterface
    {
        return new class(self::ALLOWED_TAGS, self::ALLOWED_FILTERS, self::ALLOWED_FUNCTIONS) implements SecurityPolicyInterface {
            /**
             * @param string[] $allowedTags
             * @param string[] $allowedFilters
             * @param string[] $allowedFunctions
             */
            public function __construct(
                private readonly array $allowedTags,
                private readonly array $allowedFilters,
                private readonly array $allowedFunctions,
            ) {
            }

            public function checkSecurity($tags, $filters, $functions): void
            {
                foreach ($tags as $tag) {
                    if (!in_array($tag, $this->allowedTags, true)) {
                        throw new SecurityNotAllowedTagError(sprintf('Tag "%s" is not allowed.', $tag), $tag);
                    }
                }

                foreach ($filters as $filter) {
                    if (!in_array($filter, $this->allowedFilters, true)) {
                        throw new SecurityNotAllowedFilterError(sprintf('Filter "%s" is not allowed.', $filter), $filter);
                    }
                }

                foreach ($functions as $function) {
                    if (!in_array($function, $this->allowedFunctions, true)) {
                        throw new SecurityNotAllowedFunctionError(sprintf('Function "%s" is not allowed.', $function), $function);
                    }
                }
            }

            public function checkMethodAllowed($obj, $method): void
            {
                // Bewusst erlaubt: das Feature soll Zugriff auf alle Shopware-Variablen bieten.
            }

            public function checkPropertyAllowed($obj, $property): void
            {
                // Bewusst erlaubt, siehe checkMethodAllowed().
            }
        };
    }
}
