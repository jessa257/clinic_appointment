function validateForm() {
    let name = document.getElementById("name").value;
    let contact = document.getElementById("contact").value;
    let date = document.getElementById("date").value;
    let time = document.getElementById("time").value;

    if (name === "" || contact === "" || date === "" || time === "") {
        alert("Please fill out all required fields!");
        return false;
    }
    return true;
}