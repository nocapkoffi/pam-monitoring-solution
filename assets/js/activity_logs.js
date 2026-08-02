document.addEventListener("DOMContentLoaded", function(){

    const search = document.getElementById("searchActivities");

    if(!search) return;

    search.addEventListener("keyup", function(){

        const value = this.value.toLowerCase();

        document.querySelectorAll("#activityTable tbody tr").forEach(function(row){

            row.style.display = row.innerText.toLowerCase().includes(value)
                ? ""
                : "none";

        });

    });

});