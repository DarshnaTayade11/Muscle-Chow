document.addEventListener('DOMContentLoaded', function () {
  var el = document.getElementById('sameBillingBtn')
  if (!el) return

  function toggle () {
    var pressed = el.getAttribute('aria-pressed') === 'true'
    el.setAttribute('aria-pressed', String(!pressed))
    var icon = el.querySelector('i')
    if (!pressed) {
      icon.className = 'bi bi-check-square-fill text-success'
    } else {
      icon.className = 'bi bi-square text-secondary'
    }
  // Optional: copy shipping -> billing fields when active
  }
  el.addEventListener('click', toggle)
  el.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault()
      toggle()
    }
  })
})

document.addEventListener('DOMContentLoaded', function () {
  // Make Edit/Remove links work for address cards
  document.querySelectorAll('.at-actions a').forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault()
      var action = this.textContent.trim().toLowerCase()
      var card = this.closest('.at-card')
      if (!card) return
      if (action === 'remove') {
        if (confirm('Remove this address?')) {
          var col = card.closest('.col-md-6')
          if (col) col.remove()
          else card.remove()
        }
      } else if (action === 'edit') {
        var nameEl = card.querySelector('strong')
        if (!nameEl) return
        var newName = prompt('Edit full name for this address:', nameEl.textContent.trim())
        if (newName !== null) nameEl.textContent = newName.trim()
      } else {
        // fallback: follow original href
        window.location = this.href
      }
    })
  })
})

function openModal () {
  document.getElementById('modal').style.display = 'flex'
}

function closeModal () {
  document.getElementById('modal').style.display = 'none'
}

/* click outside close */
window.addEventListener('click', function (e) {
  let modal = document.getElementById('modal')
  if (e.target === modal) {
    modal.style.display = 'none'
  }
})

// ========================login=============
function togglePassword (id, btn) {
  const input = document.getElementById(id)
  const icon = btn.querySelector('i')
  if (input.type === 'password') {
    input.type = 'text'
    icon.className = 'bi bi-eye-slash'
  } else {
    input.type = 'password'
    icon.className = 'bi bi-eye'
  }
}


// ==========wishlist============ //
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {

        const tooltip = new bootstrap.Tooltip(el, {
            trigger: 'manual'
        });

        el.addEventListener('click', function () {
            tooltip.show();

            setTimeout(function () {
                tooltip.hide();
            }, 700); 
        });

    });

});

//==============range sector===============//
let minRange = document.getElementById("minRange");
let maxRange = document.getElementById("maxRange");

let minValue = document.getElementById("minValue");
let maxValue = document.getElementById("maxValue");


function updatePrice(){

    let min = Number(minRange.value);
    let max = Number(maxRange.value);


    if(min >= max){
        minRange.value = max - 1;
        min = max - 1;
    }


    minValue.innerHTML = min;
    maxValue.innerHTML = max;
}


minRange.oninput = updatePrice;
maxRange.oninput = updatePrice;