import template from './sw-cms-el-special-video-upload.html.twig';

const { Component } = Shopware;

/**
 * Upload-Feld für das Video-Element. Erweitert `sw-media-compact-upload-v2`, weil dessen
 * Medienauswahl-Dialog sonst fest auf Bilder (`image/*`) filtert und ein Bild-Icon zeigt.
 */
Component.extend('sw-cms-el-special-video-upload', 'sw-media-compact-upload-v2', {
    template,
});
