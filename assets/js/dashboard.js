document.addEventListener("DOMContentLoaded", function () {

    const loginCanvas = document.getElementById("loginChart");

    if (loginCanvas) {

        new Chart(loginCanvas, {
            type: "bar",
            data: {
                labels: ["Successful", "Failed"],
                datasets: [{
                    data: [
                        Number(loginCanvas.dataset.success),
                        Number(loginCanvas.dataset.failed)
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

    }

});



// Refresh dashboard every 10 seconds

setInterval(function(){

    fetch("dashboard_data.php")

    .then(response=>response.json())

    .then(data=>{

        document.getElementById("openAlerts").innerHTML=data.alerts;

        document.getElementById("failedLogins").innerHTML=data.failed;

        document.getElementById("successfulLogins").innerHTML=data.success;

        document.getElementById("activities").innerHTML=data.activities;

    });

},10000);