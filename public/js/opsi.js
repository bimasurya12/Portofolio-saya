const btnWork = document.getElementById("btn-work");
const btnCert = document.getElementById("btn-cert");
const workExp = document.getElementById("work-experience");
const certExp = document.getElementById("certificate-experience");

btnWork.addEventListener("click", () => {
    btnWork.classList.add("btn-primary");
    btnWork.classList.remove("btn-outline-primary");
    btnCert.classList.add("btn-outline-primary");
    btnCert.classList.remove("btn-primary");

    workExp.classList.remove("d-none");
    certExp.classList.add("d-none");
});

btnCert.addEventListener("click", () => {
    btnCert.classList.add("btn-primary");
    btnCert.classList.remove("btn-outline-primary");
    btnWork.classList.add("btn-outline-primary");
    btnWork.classList.remove("btn-primary");

    certExp.classList.remove("d-none");
    workExp.classList.add("d-none");
});
