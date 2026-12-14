/**
 * Ersetzt den angezeigten Task-Text direkt im DOM durch ein Eingabefeld,
 * damit ein Task ohne Seitenwechsel bearbeitet werden kann (Inline-Editing).
 */
function editTask(button) {
    const task = button.closest(".flows");
    const taskText = task.querySelector(".task-text");

    const form = button.closest(".edit-form");

    const input = document.createElement("input");

    input.type = "text";
    input.name = "task";
    input.className = "edit-input";
    input.value = taskText.textContent.trim();
    input.maxLength = 200;
    input.required = true;

    form.insertBefore(input, button);
    taskText.remove();

    button.remove();

    const saveButton = document.createElement("button");

    saveButton.type = "submit";
    saveButton.className = "save-button";
    saveButton.setAttribute("aria-label", "Save task");
    saveButton.innerHTML = '<i class="fa fa-check"></i>';

    form.appendChild(saveButton);

    input.focus();
}
