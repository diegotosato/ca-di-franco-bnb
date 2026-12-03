/* Apertura e chiusura del cassetto dell'assistente, non ancora collegato. */
(function () {
    "use strict";

    const box = document.querySelector("#franco");
    const chat = document.querySelector("#chat");
    let opener = null;
    let closeTimer = null;

    function open(from) {
        if (chat) {
            chat.scrollIntoView({ block: "start" });
            return;
        }

        if (!box) return;
        clearTimeout(closeTimer);
        opener = from;
        box.hidden = false;
        document.body.classList.add("f-open");
        requestAnimationFrame(() => box.classList.add("is-open"));
        document.querySelector("#f-close")?.focus();
    }

    function close() {
        if (!box) return;
        box.classList.remove("is-open");
        document.body.classList.remove("f-open");
        closeTimer = setTimeout(() => {
            box.hidden = true;
        }, 200);
        opener?.focus();
    }

    // document
    //     .querySelectorAll("[data-franco-open], [data-ask]")
    //     .forEach((button) => {
    //         button.addEventListener("click", () => open(button));
    //     });

    // document.querySelector("#f-close")?.addEventListener("click", close);
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && box && !box.hidden) close();
    });
})();
