import template from './sw-cms-el-config-special-opening-hours.html.twig';
import './sw-cms-el-config-special-opening-hours.scss';

const { Component, Mixin } = Shopware;

Component.register('sw-cms-el-config-special-opening-hours', {
    template,

    mixins: [
        Mixin.getByName('cms-element')
    ],

    data() {
        return {
            days: ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']
        };
    },

    computed: {
        displayStyleOptions() {
            return ['table', 'list'].map((value) => ({
                value,
                label: this.$t(`specialBlocks.openingHours.config.displayStyleOptions.${value}`)
            }));
        },

        timeFormatOptions() {
            return ['24h', '12h'].map((value) => ({
                value,
                label: this.$t(`specialBlocks.openingHours.config.timeFormatOptions.${value}`)
            }));
        },

        currentDisplayStyle: {
            get() {
                return this.element?.config?.displayStyle?.value || 'table';
            },
            set(value) {
                this.element.config.displayStyle.value = value;
                this.onElementUpdate(this.element);
            }
        },

        currentTimeFormat: {
            get() {
                return this.element?.config?.timeFormat?.value || '24h';
            },
            set(value) {
                this.element.config.timeFormat.value = value;
                this.onElementUpdate(this.element);
            }
        }
    },

    created() {
        this.createdComponent();
    },

    methods: {
        createdComponent() {
            this.initElementConfig('special-opening-hours');
        },

        onElementUpdate(element) {
            this.$emit('element-update', element);
        },


        isDayClosed(day) {
            return this.element.config[`${day}_closed`]?.value || false;
        },

        toggleDayClosed(day) {
            const configKey = `${day}_closed`;
            this.element.config[configKey].value = !this.element.config[configKey].value;
            
            // Clear times when day is closed
            if (this.element.config[configKey].value) {
                this.element.config[`${day}_morning_open`].value = '';
                this.element.config[`${day}_morning_close`].value = '';
                this.element.config[`${day}_afternoon_open`].value = '';
                this.element.config[`${day}_afternoon_close`].value = '';
            }
            
            this.onElementUpdate(this.element);
        },

        updateTime(day, period, type, value) {
            const configKey = `${day}_${period}_${type}`;
            this.element.config[configKey].value = value;
            this.onElementUpdate(this.element);
        }
    }
});