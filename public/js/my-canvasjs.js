//* Canvas js charts
// import CanvasJS from "canvasjs";


const chart = new CanvasJS.Chart('users', {
    animationEnabled: true,
    theme: 'light2',
    title: { text: 'Users chart'},
    axisY: {title: 'Age of users', titleFontColor: 'tomato', titleFontSize: 24},
    axisX: {title: 'Names of users', titleFontColor: 'tomato', titleFontSize: 24},
    data: [{
        type: 'column',
        dataPoints: [
            { label: 'Ahmed', y: 17 },
            { label: 'Ali', y: 20 },
            { label: 'Gamal', y: 16 },
            { label: 'Mohammed', y: 32 },
            { label: 'Gamal', y: 43 },
        ]
    }]
})

chart.render()
