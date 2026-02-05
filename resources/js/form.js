const form = document.getElementById('inscriptionForm');

form.addEventListener('submit', (e) => {
  e.preventDefault();

  const nom = document.getElementById('nom').value.trim();
  const email = document.getElementById('email').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const programme = document.getElementById('programme').value;

  if (!nom || !email || !phone || !programme) {
    alert("Veuillez remplir tous les champs.");
    return;
  }

  alert(`Merci ${nom} ! Votre inscription pour "${programme}" a été enregistrée.`);
  form.reset();
});
