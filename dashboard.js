var model = null;
var chart = null;

function train() {
    var datasetId = document.getElementById("dataset").value;
    var epochs = parseInt(document.getElementById("epochs").value);
    var lr = parseFloat(document.getElementById("lr").value);

    if(datasetId == "") {
        alert("Select dataset first");
        return;
    }

    fetch("get_dataset_data.php?id=" + datasetId)
    .then(function(response) {
        return response.text();
    })
    .then(function(csv) {
        var data = parseCSV(csv);
        
        if(data.length == 0) {
            alert("Dataset is empty!");
            return;
        }
        
        model = trainModel(data, epochs, lr);
        displayResult();
        drawGraph(data);
    });
}

function parseCSV(csv) {
    var lines = csv.trim().split("\n");
    var data = [];

    for(var i = 0; i < lines.length; i++) {
        var parts = lines[i].split(",");
        var x = parseFloat(parts[0]);
        var y = parseFloat(parts[1]);

        if(!isNaN(x) && !isNaN(y)) {
            data.push({x: x, y: y});
        }
    }
    return data;
}

function trainModel(data, epochs, lr) {
    var w = 0;
    var b = 0;
    var n = data.length;

    for(var e = 0; e < epochs; e++) {
        var dw = 0;
        var db = 0;

        for(var i = 0; i < n; i++) {
            var x = data[i].x;
            var y = data[i].y;
            var pred = w*x + b;

            dw += 2 * (pred - y) * x;
            db += 2 * (pred - y);
        }

        dw = dw / n;
        db = db / n;

        w = w - lr * dw;
        b = b - lr * db;
    }

    return {w: w, b: b, data: data};
}

function displayResult() {
    var totalError = 0;
    var data = model.data, w = model.w, b = model.b;
    
    for(var i = 0; i < data.length; i++) {
        var x = data[i].x;
        var y_true = data[i].y;
        var y_pred = w * x + b;
        var error = y_pred - y_true;
        totalError += error * error;
    }
    var mse = totalError / data.length;

    var html = "<p><strong>Weight (w):</strong> " + model.w.toFixed(4) + "</p>";
    html += "<p><strong>Bias (b):</strong> " + model.b.toFixed(4) + "</p>";
    html += "<p><strong>Equation:</strong> Y = " + model.w.toFixed(4) + " * X + " + model.b.toFixed(4) + "</p>";
    html += "<p><strong>Mean Squared Error (MSE):</strong> " + mse.toFixed(4) + "</p>";
    
    document.getElementById("result").innerHTML = html;
}

function predict() {
    if(model == null) {
        alert("Train model first");
        return;
    }

    var x = parseFloat(document.getElementById("x").value);

    if(isNaN(x)) {
        alert("Enter valid number");
        return;
    }

    var y = model.w * x + model.b;

    document.getElementById("prediction").innerHTML = 
    "<h3>Prediction: Y = " + y.toFixed(4) + "</h3>";
}

function drawGraph(data) {
    var ctx = document.getElementById("chart").getContext('2d');

    var lineData = [];
    var xValues = data.map(d => d.x);
    var minX = Math.min(...xValues);
    var maxX = Math.max(...xValues);

    lineData.push({x: minX, y: model.w * minX + model.b});
    lineData.push({x: maxX, y: model.w * maxX + model.b});

    if(chart != null) {
        chart.destroy();
    }

    chart = new Chart(ctx, {
        type: 'scatter',
        data: {
            datasets: [
                {
                    label: 'Data Points',
                    data: data,
                    backgroundColor: '#d794ff',
                    pointRadius: 5
                },
                {
                    label: 'Fitted Line',
                    data: lineData,
                    type: 'line',
                    borderColor: '#ff6666',
                    borderWidth: 3,
                    fill: false,
                    pointRadius: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            legend: {
                display: true,
                labels: {
                    fontColor: '#d794ff',
                    fontSize: 14
                }
            },
            scales: {
                xAxes: [{
                    type: 'linear',
                    display: true,
                    gridLines: {
                        color: 'rgba(127, 90, 240, 0.3)',
                        lineWidth: 1
                    },
                    ticks: {
                        display: false
                    }
                }],
                yAxes: [{
                    display: true,
                    gridLines: {
                        color: 'rgba(127, 90, 240, 0.3)',
                        lineWidth: 1
                    },
                    ticks: {
                        display: false
                    }
                }]
            }
        }
    });
}