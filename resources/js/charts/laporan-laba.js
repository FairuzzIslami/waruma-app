import Chart from 'chart.js/auto';

let categoryChartInstance = null;

const formatRupiah = (value) => {
  return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
};

const wrapLabel = (label, maxChars = 16) => {
  if (!label || label.length <= maxChars) return label;
  const words = label.split(' ');
  const lines = [];
  let currentLine = '';

  words.forEach((word) => {
    if ((currentLine + ' ' + word).trim().length <= maxChars) {
      currentLine = (currentLine + ' ' + word).trim();
    } else {
      if (currentLine) lines.push(currentLine);
      currentLine = word;
    }
  });
  if (currentLine) lines.push(currentLine);
  return lines;
};

export function renderWarumaCategoryChart(data) {
  // 1. WAJIB hancurkan grafik lama terlebih dahulu setiap kali fungsi dipanggil
  if (categoryChartInstance) {
    categoryChartInstance.destroy();
    categoryChartInstance = null;
  }

  const canvas = document.getElementById('warumaCategoryProfitChart');
  // 2. Jika data kosong (misal Hari Ini belum ada transaksi), berhenti setelah grafik lama dibersihkan
  if (!canvas || !data || !Array.isArray(data.labels) || data.labels.length === 0) {
    return;
  }

  const formattedLabels = data.labels.map((lbl) => wrapLabel(lbl, 16));

  categoryChartInstance = new Chart(canvas.getContext('2d'), {
    type: 'bar',
    data: {
      labels: formattedLabels,
      datasets: [
        {
          label: 'Keuntungan',
          data: data.laba,
          backgroundColor: '#F6B90E',
          hoverBackgroundColor: '#232323',
          borderColor: '#232323',
          borderWidth: 2,
          borderRadius: { topLeft: 10, topRight: 10, bottomLeft: 0, bottomRight: 0 },
          borderSkipped: 'bottom',
          maxBarThickness: 54,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      layout: {
        padding: { top: 12, right: 10, left: 4, bottom: 0 },
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#232323',
          titleColor: '#F6B90E',
          bodyColor: '#FFFFFF',
          titleFont: { family: 'Poppins', weight: 'bold', size: 12 },
          bodyFont: { family: 'Nunito Sans', weight: 'bold', size: 12 },
          padding: 12,
          cornerRadius: 10,
          displayColors: false,
          callbacks: {
            title: (items) => {
              const idx = items[0].dataIndex;
              return data.labels[idx];
            },
            label: (ctx) => {
              const idx = ctx.dataIndex;
              return `Untung: ${formatRupiah(ctx.raw)} (${data.margins[idx] ?? 0}%)`;
            },
            afterLabel: (ctx) => {
              const idx = ctx.dataIndex;
              return `Terjual: ${data.qty[idx] ?? 0} item • Omzet: ${formatRupiah(data.omzet[idx] ?? 0)}`;
            },
          },
        },
      },
      scales: {
        x: {
          grid: { display: false },
          border: { color: '#232323', width: 2 },
          ticks: {
            color: '#232323',
            maxRotation: 0,
            minRotation: 0,
            autoSkip: false,
            padding: 6,
            font: { family: 'Poppins', weight: 'bold', size: 11 },
          },
        },
        y: {
          beginAtZero: true,
          border: { display: false },
          grid: {
            color: '#E5E7EB',
            tickLength: 0,
          },
          ticks: {
            color: '#6B7280',
            padding: 8,
            font: { family: 'Nunito Sans', weight: 'bold', size: 11 },
            callback: (val) => {
              if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + 'jt';
              if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
              return 'Rp ' + val;
            },
          },
        },
      },
    },
  });
}

// Render pertama kali saat halaman dimuat
const initialCanvas = document.getElementById('warumaCategoryProfitChart');
if (initialCanvas?.dataset.chart) {
  renderWarumaCategoryChart(JSON.parse(initialCanvas.dataset.chart));
}

// Re-render setiap kali filter periode / custom tanggal berubah
const bindLivewireChartEvent = () => {
  window.Livewire.on('update-category-chart', ({ chartData }) => {
    setTimeout(() => renderWarumaCategoryChart(chartData), 50);
  });
};

if (window.Livewire) {
  bindLivewireChartEvent();
} else {
  document.addEventListener('livewire:init', bindLivewireChartEvent);
}
