document.addEventListener("DOMContentLoaded", function(){

    const search=document.getElementById("searchAlerts");

    if(!search) return;

    search.addEventListener("keyup",function(){

        let value=this.value.toLowerCase();

        document.querySelectorAll("#alertsTable tbody tr").forEach(function(row){

            row.style.display=row.innerText.toLowerCase().includes(value)
                ? ""
                : "none";

        });

    });

});