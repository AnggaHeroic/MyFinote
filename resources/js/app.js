import { initChart } from './components/chart';
import { initSidebar } from './components/sidebar';
import { initConfirmDialog } from './components/confirm-dialog';

document.addEventListener('DOMContentLoaded', () => {
    initChart();
    initSidebar();
    initConfirmDialog();
});