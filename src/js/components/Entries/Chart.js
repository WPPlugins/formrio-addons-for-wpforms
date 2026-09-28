import { Bar } from 'react-chartjs-2';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Tooltip,
} from 'chart.js';

ChartJS.register(CategoryScale, LinearScale, BarElement, Tooltip);

export default function Chart({ stats }) {

    const total = stats.reduce((sum, item) => sum + item.total, 0);

    const data = {
        labels: stats.map(item => {
            const date = new Date(item.day);
            return date.toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
        }),
        datasets: [
            {
                label: wp.i18n.__('Submissions', 'formrio-addons-for-wpforms'),
                data: stats.map(item => item.total),
                backgroundColor: '#cd6622',
                borderRadius: 3,
                maxBarThickness: 14,
            },
        ],
    };

    const options = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false },
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { maxTicksLimit: 10, font: { size: 11 } },
            },
            y: {
                beginAtZero: true,
                ticks: { precision: 0, font: { size: 11 } },
                grid: { color: '#E4E9F0' },
            },
        },
    };

    return (
        <div className="fawpf-entries-chart">
            <div className="chart-head">
                <h3>{wp.i18n.__('Submissions (Last 30 Days)', 'formrio-addons-for-wpforms')}</h3>
                <span className="chart-total">
                    {wp.i18n.sprintf(wp.i18n.__('%d total', 'formrio-addons-for-wpforms'), total)}
                </span>
            </div>

            <div className="chart-body">
                <Bar data={data} options={options} />
            </div>
        </div>
    );
}
