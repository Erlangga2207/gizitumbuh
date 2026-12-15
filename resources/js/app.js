import Alpine from 'alpinejs';

// Warna grafik sesuai docs/DESIGN.md bagian "Grafik pertumbuhan".
const COLORS = {
    median: '#0F582B',
    sd2: '#C98A00',
    sd3: '#B42318',
    danger: 'rgba(254, 243, 242, 0.6)',
    point: '#FD8928',
    line: '#262C23',
};

const fmt = (n, d = 1) => n.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d });
const fmtZ = (z) => (z === null ? '–' : (z > 0 ? '+' : '') + fmt(z, 2).replace('-', '−'));

// Grafik pertumbuhan. Chart.js dimuat terpisah (dynamic import) hanya di halaman yang membutuhkannya.
Alpine.data('growthChart', (data) => ({
    tab: 'lhfa',
    chart: null,
    async init() {
        const { default: Chart } = await import('chart.js/auto');
        this.Chart = Chart;
        this.render();
    },
    show(tab) {
        this.tab = tab;
        this.render();
    },
    ariaLabel() {
        const d = data[this.tab];
        return `Grafik ${d.yLabel} menurut ${d.xLabel} dengan ${d.points.length} titik pengukuran dibandingkan garis standar WHO.`;
    },
    render() {
        const d = data[this.tab];
        const line = (key, label, color, dash, fill = false) => ({
            type: 'line',
            label,
            data: d.lines.map((r) => ({ x: r.x, y: r[key] })),
            borderColor: color,
            borderWidth: key === 'sd0' ? 2 : 1.5,
            borderDash: dash ? [6, 4] : [],
            pointRadius: 0,
            fill,
            backgroundColor: COLORS.danger,
            tension: 0.3,
        });
        const isAge = d.xLabel.startsWith('Umur');
        const unitY = d.yLabel.includes('kg') ? 'kg' : 'cm';

        this.chart?.destroy();
        this.chart = new this.Chart(this.$refs.canvas, {
            data: {
                datasets: [
                    {
                        type: 'line',
                        label: 'Anak Anda',
                        data: d.points,
                        borderColor: COLORS.line,
                        borderWidth: 1.5,
                        pointBackgroundColor: COLORS.point,
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        order: 0,
                    },
                    line('sd3', '+3 SD', COLORS.sd3, true),
                    line('sd2', '+2 SD', COLORS.sd2, true),
                    line('sd0', 'Median (0 SD)', COLORS.median, false),
                    line('sd2neg', '−2 SD', COLORS.sd2, true, 'start'),
                    line('sd3neg', '−3 SD', COLORS.sd3, true),
                ],
            },
            options: {
                maintainAspectRatio: false,
                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 300 },
                interaction: { mode: 'nearest', intersect: true },
                scales: {
                    x: { type: 'linear', title: { display: true, text: d.xLabel }, ticks: { callback: (v) => fmt(v, 0) } },
                    y: { title: { display: true, text: d.yLabel }, ticks: { callback: (v) => fmt(v, 0) } },
                },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 12 }, filter: (i) => i.text !== undefined } },
                    tooltip: {
                        filter: (item) => item.datasetIndex === 0,
                        callbacks: {
                            label: (ctx) => {
                                const p = ctx.raw;
                                const x = isAge ? `Umur ${fmt(p.x)} bln` : `${fmt(p.x)} cm`;
                                return `${x} · ${fmt(p.y)} ${unitY} · ${fmtZ(p.z)} SD`;
                            },
                        },
                    },
                },
            },
        });
    },
}));

window.Alpine = Alpine;
Alpine.start();
