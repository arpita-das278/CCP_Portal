function toggleCommittee() {
    let section = document.getElementById("committeeSection");

    if (section.style.display === "block") {
        section.style.display = "none";
    } else {
        section.style.display = "block";
    }
}