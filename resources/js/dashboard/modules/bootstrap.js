import * as bootstrap from "bootstrap";

// Bootstrap
// Note: If you want to make bootstrap globally available, e.g. for using `bootstrap.modal`
window.bootstrap = bootstrap;

setTimeout(function () {
    if (document.querySelector(".alert") != null) {
        bootstrap.Alert.getOrCreateInstance(document.querySelector(".alert")).close();
    }
}, 3000);