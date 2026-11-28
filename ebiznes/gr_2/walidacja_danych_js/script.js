// walidacja imienia
function validateName() {
    // pobieramy pole imienia
    const field = document.getElementById("name");

    // pobieramy miejsce na komunikat
    const message = document.getElementById("nameError");

    // pobieramy wpisane imię
    const name = field.value.trim()

    // sprawdzamy czy pole jest puste
    if (name === "") {
        message.textContent = "Podaj imię";
        message.className = "error";
        return false;
    }

    // sprawdzenie długości imienia (minimum 2 znaki)
    if (name.length < 2) {
        message.textContent = "Imię musi mieć co najmniej 2 znaki";
        message.className = "error";
        return false;
    }

    // imię jest poprawne
    message.textContent = "✅ Imię jest poprawne";
    message.className = "success";

    return true;
   
}

// walidacja wieku
function validateAge() {
    // pobieramy pole wieku
    const field = document.getElementById("age");

    // pobieramy miejsce na komunikat
    const message = document.getElementById("ageError");

    // pobieramy wpisany wiek
    const ageText = field.value.trim()

    // sprawdzamy czy pole jest puste
    if (ageText === "") {
        message.textContent = "Podaj wiek";
        message.className = "error";
        return false;
    }

    // sprawdzamy, czy wpisano wyłącznie cyfry
    if (!/^[0-9]+$/.test(ageText)) {
        message.textContent = "Wiek może zawierać tylko cyfry";
        message.className = "error";
        return false;
    }

    const age = Number(ageText);
    
    // sprawdzamy, czy wiek mieści się w przedziale 1-150
    if (age < 1 || age > 150) {
        message.textContent = "Wiek musi być od 1 do 150 lat";
        message.className = "error";
        return false;
    }

    // imię jest poprawne
    message.textContent = "✅ Wiek jest poprawny";
    message.className = "success";

    return true;
   
}

// walidacja całego formularza
function validateForm() {
    let valid = true;

    if (!validateName()) {
        valid = false;
    }

    if (!validateAge()) {
        valid = false;
    }

    return valid;
}

// sprawdzenie pól po ich opuszczeniu
document.getElementById("name").addEventListener("blur", validateName);
document.getElementById("age").addEventListener("blur", validateAge);

// wysłanie formularza
const form = document.getElementById("registrationForm");

form.addEventListener("submit", function(event){
    event.preventDefault();

    const valid = validateForm();

    if (!valid) {
        return;
    }

    const name = document.getElementById("name").value.trim();
    const age = document.getElementById("age").value.trim();

    showResult(name, age);
    
});

// wyświetlenie podsumowania
function showResult(name, age) {
    // ukrywamy formularz
    document.getElementById("formCard").classList.add("hidden");

    // pokazujemy podsumowanie (resultCard)
    document.getElementById("resultCard").classList.remove("hidden");

    // wyświetlamy dane
    document.getElementById("result").innerHTML = `
    <strong>Dane uczestnika:</strong><br><br>
    Imię i nazwisko:
    <b>${name}</b><br>
    Wiek: <b>${age} lata</b>
    `;
}
// poprawianie danych
function editData() {
    // ukrywamy podsumowanie
    document.getElementById("resultCard").classList.add("hidden");

    // pokazujemy formularz
    document.getElementById("formCard").classList.remove("hidden");

}