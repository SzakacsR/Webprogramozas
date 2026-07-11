// External JavaScript - required
// TutorBooking main JS - uses Fetch API / AJAX

document.addEventListener('DOMContentLoaded', () => {

  // client side validation helper
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  const regForm = document.getElementById('registerForm');
  if (regForm) {
    regForm.addEventListener('submit', async (e) => {
      const email = regForm.querySelector('[name=email]').value.trim();
      const pass = regForm.querySelector('[name=password]').value;
      if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Érvénytelen e-mail formátum.');
        return;
      }
      if (pass.length < 6) {
        e.preventDefault();
        alert('A jelszó minimum 6 karakter.');
        return;
      }
      // AJAX live email check
      try {
        const res = await fetch((window.BASE_URL || '/') + 'api/check_email.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({email})
        });
        const data = await res.json();
        if (data.exists) {
          e.preventDefault();
          alert('Ez az e-mail már foglalt.');
        }
      } catch(err) { /* ignore, server will validate */ }
    });
  }

  // Booking slot availability check
  const bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    const teacherSelect = bookingForm.querySelector('[name=teacher_id]');
    const dateInput = bookingForm.querySelector('[name=start_datetime]');
    const durationSelect = bookingForm.querySelector('[name=duration]');
    const checkBtn = document.getElementById('checkAvailabilityBtn');
    const resultDiv = document.getElementById('availabilityResult');

    if (checkBtn) {
      checkBtn.addEventListener('click', async () => {
        const teacher_id = teacherSelect.value;
        const start_datetime = dateInput.value;
        const duration = durationSelect.value;
        if (!teacher_id || !start_datetime) {
          resultDiv.innerHTML = '<span class="text-warning">Válassz tanárt és időpontot.</span>';
          return;
        }
        resultDiv.textContent = 'Ellenőrzés...';
        try {
          const res = await fetch((window.BASE_URL || '/') + 'api/check_availability.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({teacher_id, start_datetime, duration})
          });
          const data = await res.json();
          if (data.available) {
            resultDiv.innerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill"></i> Szabad időpont!</span>';
          } else {
            resultDiv.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle-fill"></i> Foglalt / átfedés</span>';
          }
        } catch (err) {
          resultDiv.textContent = 'Hiba ellenőrzés közben.';
        }
      });
    }
  }

  // AJAX cancel booking
  document.querySelectorAll('.btn-cancel-booking').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      if(!confirm('Biztosan lemondod? Legalább 6 órával előtte lehetséges.')) return;
      const id = btn.dataset.id;
      const res = await fetch((window.BASE_URL || '/') + 'api/cancel_booking.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({booking_id: id})
      });
      const data = await res.json();
      alert(data.message || (data.success ? 'Lemondva' : 'Hiba'));
      if (data.success) location.reload();
    });
  });

});
