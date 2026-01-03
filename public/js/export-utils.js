/**
 * Export Utility for IVM System
 * Handles PDF generation using html2pdf.js
 */

const ExportUtils = {
    /**
     * Load html2pdf library dynamically
     * @returns {Promise}
     */
    loadLibrary: function () {
        return new Promise((resolve, reject) => {
            if (window.html2pdf) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js';
            script.onload = () => resolve();
            script.onerror = () => reject(new Error('Failed to load html2pdf library'));
            document.head.appendChild(script);
        });
    },

    /**
     * Export a specific element to PDF
     * @param {string} elementId - The ID of the element to export
     * @param {string} filename - The desired filename
     * @param {object} options - Optional configuration overrides
     */
    exportPdf: async function (elementId, filename = 'export.pdf', options = {}) {
        console.log(`[ExportUtils] Starting export for element: ${elementId}`);

        // Find the button that triggered this (heuristic: active element)
        const btn = document.activeElement;
        const originalText = btn ? btn.innerHTML : '';

        try {
            if (btn) {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Generating...';
                btn.disabled = true;
            }

            console.log('[ExportUtils] Loading library...');
            await this.loadLibrary();
            console.log('[ExportUtils] Library loaded.');

            const element = document.getElementById(elementId);
            if (!element) {
                console.error(`[ExportUtils] Element not found: ${elementId}`);
                alert('Error: Content to export not found. Please check console for details.');
                return;
            }

            console.log('[ExportUtils] Element found, configuring export...');

            // Default options
            // We use 'smart' formatting to try to fit content nicely
            const defaultOptions = {
                margin: 10,
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true, logging: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };

            // Merge user options with defaults
            const config = { ...defaultOptions, ...options };

            // Show loading state if possible (optional UX improvement)
            const oldCursor = document.body.style.cursor;
            document.body.style.cursor = 'wait';

            console.log('[ExportUtils] Generating PDF...');
            await html2pdf().set(config).from(element).save();
            console.log('[ExportUtils] PDF Generated/Saved.');

            document.body.style.cursor = oldCursor;

        } catch (error) {
            console.error('[ExportUtils] Export failed:', error);
            alert('Failed to generate PDF. Error: ' + (error.message || 'Unknown error'));
            document.body.style.cursor = 'default';
        } finally {
            if (btn) {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
    }
};
