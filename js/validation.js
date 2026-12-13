const validation = new JustValidate("#signup");

validation
    .addField("#name", [
        {
            rule: "required"
        },
        {
            validator: (value) => value.trim().length >= 3,
            errorMessage: "Nimen pitää olla vähintään 3 merkkiä pitkä"
        },
        {
            validator: (value) => value.trim().length <= 20,
            errorMessage: "Nimi voi olla enintään 20 merkkiä pitkä"
        },
        {
            validator: (value) => /^[\p{L}\p{N}._ -]+$/u.test(value.trim()),
            errorMessage: "Nimessä saa käyttää vain kirjaimia, numeroita, välilyöntejä sekä merkkejä . _ -"
        },
        {
            validator: async (value) => {
                const response = await fetch("validate-username.php?name=" + encodeURIComponent(value));
                if (!response.ok) return false;
                const json = await response.json();
                return json.available;
            },
            errorMessage: "Nimi on jo käytössä"
        }
    ])
    .addField("#email", [
        {
            rule: "required"
        },
        {
            rule: "email"
        },
        {
            validator: async (value) => {
                const response = await fetch("validate-email.php?email=" + encodeURIComponent(value));
                if (!response.ok) return false;
                const json = await response.json();
                return json.available;
            },
            errorMessage: "Sähköpostiosoite on jo käytössä"
        }
    ])
    .addField("#password", [
        {
            rule: "required"
        },
        {
            validator: (value) => value.length >= 8,
            errorMessage: "Salasanan pitää olla vähintään 8 merkkiä pitkä"
        },
        {
            validator: (value) => /[a-z]/i.test(value),
            errorMessage: "Salasanassa pitää olla vähintään yksi kirjain"
        },
        {
            validator: (value) => /[0-9]/.test(value),
            errorMessage: "Salasanassa pitää olla vähintään yksi numero"
        }
    ])
    .addField("#password_confirmation", [
        {
            rule: "required"
        },
        {
            validator: (value, fields) => {
                return value === fields["#password"].elem.value;
            },
            errorMessage: "Salasanat eivät täsmää"
        }
    ])
    .onSuccess(async (event) => {
        event.preventDefault();

        const form = event.target;
        const submitButton = form.querySelector('button[type="submit"]');
        const errorBox = document.getElementById("signup-server-error");
        submitButton.disabled = true;
        errorBox.textContent = "";

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: { "Accept": "application/json" }
            });
            const result = await response.json();

            if (response.ok && result.success) {
                window.location.assign("signup-success.html");
                return;
            }

            errorBox.className = "auth-server-error";
            errorBox.textContent = result.error || "Rekisteröityminen epäonnistui.";
        } catch (error) {
            errorBox.className = "auth-server-error";
            errorBox.textContent = "Rekisteröityminen epäonnistui. Yritä uudelleen.";
        } finally {
            submitButton.disabled = false;
        }
    });












