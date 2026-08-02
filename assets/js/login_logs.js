document.addEventListener("DOMContentLoaded", function(){

    const search = document.getElementById("searchLogs");

    if(!search) return;

    search.addEventListener("keyup", function(){

        let value = this.value.toLowerCase();

        document.querySelectorAll("#logsTable tbody tr").forEach(function(row){

            row.style.display =
                row.innerText.toLowerCase().includes(value)
                ? ""
                : "none";

        });

    });

});