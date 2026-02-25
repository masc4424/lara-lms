// (function(){
//     const purpleColor = '#836AF9',
//         yellowColor = '#ffe800',
//         cyanColor = '#28dac6',
//         orangeColor = '#FF8132',
//         orangeLightColor = '#FDAC34',
//         oceanBlueColor = '#299AFF',
//         greyColor = '#4F5D70',
//         greyLightColor = '#EDF1F4',
//         blueColor = '#2B9AFF',
//         blueLightColor = '#84D0FF';

//         let cardColor, headingColor, labelColor, borderColor, legendColor;

//         if (isDarkStyle) {
//           cardColor = config.colors_dark.cardColor;
//           headingColor = config.colors_dark.headingColor;
//           labelColor = config.colors_dark.textMuted;
//           legendColor = config.colors_dark.bodyColor;
//           borderColor = config.colors_dark.borderColor;
//         } else {
//           cardColor = config.colors.cardColor;
//           headingColor = config.colors.headingColor;
//           labelColor = config.colors.textMuted;
//           legendColor = config.colors.bodyColor;
//           borderColor = config.colors.borderColor;
//         }
      
//         // Set height according to their data-height
//         // --------------------------------------------------------------------
//         const chartList = document.querySelectorAll('.chartjs');
//         chartList.forEach(function (chartListItem) {
//           chartListItem.height = chartListItem.dataset.height;
//         });

//     const doughnutChart = document.getElementById('doughnutChart');
//     if (doughnutChart) {
//       const doughnutChartVar = new Chart(doughnutChart, {
//         type: 'doughnut',
//         data: {
//           labels: ['Strong', 'Weak', 'Very Weak', 'Unsure'],
//           datasets: [
//             {
//               data: [36, 28, 14, 72],
//               backgroundColor: [greyLightColor, blueColor, cyanColor, yellowColor],
//               borderWidth: 0,
//               pointStyle: 'rectRounded'
//             }
//           ]
//         },
//         options: {
//           responsive: true,
//           animation: {
//             duration: 500
//           },
//           cutout: '68%',
//           plugins: {
//             legend: {
//               display: false
//             },
//             tooltip: {
//               callbacks: {
//                 label: function (context) {
//                   const label = context.labels || '',
//                     value = context.parsed;
//                   const output = ' ' + label + ' : ' + value + ' %';
//                   return output;
//                 }
//               },
//               // Updated default tooltip UI
//               rtl: isRtl,
//               backgroundColor: cardColor,
//               titleColor: headingColor,
//               bodyColor: legendColor,
//               borderWidth: 1,
//               borderColor: borderColor
//             }
//           }
//         }
//       });
//     }

//     const doughnutChart_2 = document.getElementById('doughnutChart_2');
//     if (doughnutChart) {
//       const doughnutChartVar = new Chart(doughnutChart_2, {
//         type: 'doughnut',
//         data: {
//           labels: ['Strong', 'Weak', 'Very Weak', 'Unsure'],
//           datasets: [
//             {
//               data: [36, 28, 14, 72],
//               backgroundColor: [greyLightColor, blueColor, cyanColor, yellowColor],
//               borderWidth: 0,
//               pointStyle: 'rectRounded'
//             }
//           ]
//         },
//         options: {
//           responsive: true,
//           animation: {
//             duration: 500
//           },
//           cutout: '68%',
//           plugins: {
//             legend: {
//               display: false
//             },
//             tooltip: {
//               callbacks: {
//                 label: function (context) {
//                   const label = context.labels || '',
//                     value = context.parsed;
//                   const output = ' ' + label + ' : ' + value + ' %';
//                   return output;
//                 }
//               },
//               // Updated default tooltip UI
//               rtl: isRtl,
//               backgroundColor: cardColor,
//               titleColor: headingColor,
//               bodyColor: legendColor,
//               borderWidth: 1,
//               borderColor: borderColor
//             }
//           }
//         }
//       });
//     }
// })();

function toggleView(viewType) {
    if (viewType === 'view') {
        document.getElementById('viewResponseSection').style.display = 'flex';
        document.getElementById('hideResponseSection').style.display = 'none';
        
        // Show only the Hide Responses button
        document.getElementById('toggleViewBtn').style.display = 'none';
        document.getElementById('toggleHideBtn').style.display = 'inline-block';
    } else {
        document.getElementById('viewResponseSection').style.display = 'none';
        document.getElementById('hideResponseSection').style.display = 'block';
        
        // Show only the View Responses button
        document.getElementById('toggleViewBtn').style.display = 'inline-block';
        document.getElementById('toggleHideBtn').style.display = 'none';
    }
}

// Initialize with view response section visible and only the Hide button showing
document.addEventListener('DOMContentLoaded', function() {
    toggleView('view');
});
