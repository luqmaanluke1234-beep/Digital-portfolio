
// Funktion för att visa och dölja information
function toggleBio(button) {
    const info = document.getElementById(button.dataset.info);

    if (!info) {
        return;
    }

    info.hidden = !info.hidden;

    button.setAttribute("aria-expanded", String(!info.hidden));

    button.textContent = info.hidden
        ? "Visa mer information"
        : "Dölj information";
}

// Funktion för att visa projektinformation
function showProject(button) {
    const project = button.dataset.project;

    const details = button.parentElement.querySelector(
        '[data-js-target="details"]'
    );

    if (details && project === "portfolio") {
        details.textContent =
            "Portfolion använder HTML, CSS och JavaScript samt principer för BEM, SEO och WCAG.";
    }
}

// ACTION-mappning
const actions = {
    "toggle-bio": toggleBio,
    "show": showProject
};

// Kopplar ACTION-krokar till motsvarande funktioner
document.addEventListener("click", function (event) {
    const button = event.target.closest("[data-js-action]");

    if (!button) {
        return;
    }

    const action = button.dataset.jsAction;

    if (Object.hasOwn(actions, action)) {
        actions[action](button);
    }
});
