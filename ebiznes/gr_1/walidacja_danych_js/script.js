// walidacja imienia
function validateName() {
    const field = document.getElementById("name");
    const message = document.getElementById("nameError");

    const name = field.value.trim();

    if (name === "") {
        message.textContent = "Podaj imię";
        message.className = "error"; 
        return false;
    }

    if (name.length < 2) {
        message.textContent = "Imię musi mieć co najmniej 2 znaki";
        message.className = "error";
        return false;
    }

    message.textContent = "✅ Imię jest poprawne";
    message.className = "success";
    return true;
}

function validateAge() {
    // pobieramy pole wieku
    const field = document.getElementById("age");

    // pobieramy miejsce na komunikat
    const message = document.getElementById("ageError");

    // pobieramy wpisaną wartość i usuwamy zbędne spacje
    const ageText = field.value.trim();

     if (ageText === "") {
        message.textContent = "Podaj wiek";
        message.className = "error"; 
        return false;
    }

    if (!/^[0-9]+$/.test(ageText)) {
        message.textContent = "Wiek może zawierać tylko cyfry";
        message.className = "error"; 
        return false;
    }

    message.textContent = "✅ Wiek jest poprawny";
    message.className = "success";

    return true;

}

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


// wysyłanie formularza
const form = document.getElementById("registrationForm");

form.addEventListener("submit", function(event){
    event.preventDefault();
    
    // sprawdzenie wszystkich pól
    const valid = validateForm();

    if (!valid) {
        return;
    }
    
    // wszystkie dane są poprawne
    const name = document.getElementById("name").value.trim();
    const age = document.getElementById("age").value.trim();

    // wyświetlamy podsumowanie
    showResult(name, age);
});

function showResult(name, age) {
    // ukrywamy formularz
    document.getElementById("formCard").classList.add("hidden");

    // pokazujemy podsumowanie
    document.getElementById("resultCard").classList.remove("hidden");

    // wyświetlamy dane
    document.getElementById("result").innerHTML = `
        <strong>Dane uczestnika:</strong><br><br>
        Imię i nazwisko:
        <b>${name}</b><br>
        Wiek: <b>${age}</b><br> 
    `;

}

// poprawianie danych
function editData() {
    // ukrywamy podsumowanie
    document.getElementById("resultCard").classList.add("hidden");

    // pokazujemy formularz
    document.getElementById("formCard").classList.remove("hidden");
}