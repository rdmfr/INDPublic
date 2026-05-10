import './bootstrap';

import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

import './prototype/styles';
import { bootTheme } from './prototype/theme';
import { bootCounters } from './prototype/counters';
import { bootTicker } from './prototype/ticker';
import { bootApexCharts } from './prototype/charts';
import { bootLeafletMap } from './prototype/map';

window.Alpine = Alpine;

Alpine.data('appShell', () => ({
    mounted: false,
    init() {
        this.mounted = true;
    },
}));

Alpine.data('regionFilter', () => ({
    open: false,
    q: '',
    selected: null,
    init() {
        const input = this.$refs.input;
        if (input && input.value) {
            this.selected = input.value;
        }
    },
    setSelected(v) {
        this.selected = v;
        if (this.$refs.input) this.$refs.input.value = v;
        this.open = false;
    },
    matches(name) {
        if (!this.q) return true;
        return String(name).toLowerCase().includes(String(this.q).toLowerCase());
    },
}));

window.addEventListener('DOMContentLoaded', () => {
    bootTheme();

    Alpine.start();

    createIcons({ icons });

    bootCounters();
    bootTicker();
    bootApexCharts();
    bootLeafletMap();
});
