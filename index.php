<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Classic Pinoy Snacks Store</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body class="bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">

  <div class="container py-5">
    <!-- Header / Title section -->
    <div class="text-center mb-5">
      <h1 class="display-3 fw-bold text-black mb-3">
        <i class="bi bi-shop"></i> Classic Pinoy Snacks
      </h1>
      <h2 class="h4 text-white-50 mb-2">Nostalgia Shop</h2>
      <p class="lead text-white bg-dark bg-opacity-25 d-inline-block px-4 py-2 rounded-pill">
        <i class="bi bi-cart-check me-2"></i>Enter cash and quantity to buy your favorite discontinued snacks
      </p>
    </div>

    <!-- Snacks grid layout -->
    <div class="row g-4">

      <!-- Snack 1: Chickadees -->
      <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg border-0 h-100 d-flex flex-column">
          <!-- Snack image and price tag -->
          <div class="position-relative overflow-hidden" style="height: 250px;">
            <img 
              src="./resources/chikadees.png" 
              class="card-img-top" 
              style="object-fit: contain; width: 100%; height: 250px; background-color: #f8f9fa;" 
              alt="Chikadees">
            <div class="position-absolute top-0 end-0 m-3">
              <span class="badge bg-success fs-4 px-3 py-2">
                ₱45
              </span>
            </div>
          </div>

          <!-- Form area -->
          <div class="card-body p-4 d-flex flex-column">
            <h5 class="card-title text-center fw-bold mb-4 fs-4" style="min-height: 3.5rem; display: flex; align-items: center; justify-content: center;">Chickadees</h5>

            <!-- Purchase form -->
            <form id="form1" onsubmit="buySnack(event, 'Chickadees', 45, 'result1')" class="flex-grow-1 d-flex flex-column">
              <!-- Cash input -->
              <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">
                  <i class="bi bi-cash-stack me-2"></i>Cash Amount
                </label>
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-light"><i class="bi bi-currency-peso"></i></span>
                  <input type="number" class="form-control" id="cash1" placeholder="0.00" required />
                </div>
              </div>

              <!-- Quantity input -->
              <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">
                  <i class="bi bi-box-seam me-2"></i>Quantity
                </label>
                <input type="number" class="form-control form-control-lg" id="qty1" placeholder="0" required />
              </div>

              <!-- Submit button -->
              <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow mt-auto">
                <i class="bi bi-cart-plus me-2"></i>Buy Now
              </button>
            </form>

            <!-- Result message display -->
            <div id="result1" class="mt-3 p-3 rounded bg-light text-center fw-semibold d-none" style="min-height: 3.5rem;"></div>
          </div>
        </div>
      </div>

      <!-- Snack 2: E-aji -->
      <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg border-0 h-100 d-flex flex-column">
          <!-- Snack image and price tag -->
          <div class="position-relative overflow-hidden" style="height: 250px;">
            <img 
              src="./resources/eaji.png" 
              class="card-img-top" 
              style="object-fit: contain; width: 100%; height: 250px; background-color: #f8f9fa;" 
              alt="E-aji">
            <div class="position-absolute top-0 end-0 m-3">
              <span class="badge bg-warning text-dark fs-4 px-3 py-2">
                ₱65
              </span>
            </div>
          </div>

          <!-- Form area -->
          <div class="card-body p-4 d-flex flex-column">
            <h5 class="card-title text-center fw-bold mb-4 fs-4" style="min-height: 3.5rem; display: flex; align-items: center; justify-content: center;">E-aji</h5>

            <!-- Purchase form -->
            <form id="form2" onsubmit="buySnack(event, 'E-aji', 65, 'result2')" class="flex-grow-1 d-flex flex-column">
              <!-- Cash input -->
              <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">
                  <i class="bi bi-cash-stack me-2"></i>Cash Amount
                </label>
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-light"><i class="bi bi-currency-peso"></i></span>
                  <input type="number" class="form-control" id="cash2" placeholder="0.00" required />
                </div>
              </div>

              <!-- Quantity input -->
              <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">
                  <i class="bi bi-box-seam me-2"></i>Quantity
                </label>
                <input type="number" class="form-control form-control-lg" id="qty2" placeholder="0" required />
              </div>

              <!-- Submit button -->
              <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow mt-auto">
                <i class="bi bi-cart-plus me-2"></i>Buy Now
              </button>
            </form>

            <!-- Result message display -->
            <div id="result2" class="mt-3 p-3 rounded bg-light text-center fw-semibold d-none" style="min-height: 3.5rem;"></div>
          </div>
        </div>
      </div>

      <!-- Snack 3: Pompoms -->
      <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg border-0 h-100 d-flex flex-column">
          <!-- Snack image and price tag -->
          <div class="position-relative overflow-hidden" style="height: 250px;">
            <img 
              src="./resources/pompoms.png" 
              class="card-img-top" 
              style="object-fit: contain; width: 100%; height: 250px; background-color: #f8f9fa;" 
              alt="Pompoms">
            <div class="position-absolute top-0 end-0 m-3">
              <span class="badge bg-danger fs-4 px-3 py-2">
                ₱95
              </span>
            </div>
          </div>

          <!-- Form area -->
          <div class="card-body p-4 d-flex flex-column">
            <h5 class="card-title text-center fw-bold mb-4 fs-4" style="min-height: 3.5rem; display: flex; align-items: center; justify-content: center;">Pompoms</h5>

            <!-- Purchase form -->
            <form id="form3" onsubmit="buySnack(event, 'Pompoms', 95, 'result3')" class="flex-grow-1 d-flex flex-column">
              <!-- Cash input -->
              <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">
                  <i class="bi bi-cash-stack me-2"></i>Cash Amount
                </label>
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-light"><i class="bi bi-currency-peso"></i></span>
                  <input type="number" class="form-control" id="cash3" placeholder="0.00" required />
                </div>
              </div>

              <!-- Quantity input -->
              <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">
                  <i class="bi bi-box-seam me-2"></i>Quantity
                </label>
                <input type="number" class="form-control form-control-lg" id="qty3" placeholder="0" required />
              </div>

              <!-- Submit button -->
              <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow mt-auto">
                <i class="bi bi-cart-plus me-2"></i>Buy Now
              </button>
            </form>

            <!-- Result message display -->
            <div id="result3" class="mt-3 p-3 rounded bg-light text-center fw-semibold d-none" style="min-height: 3.5rem;"></div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script>
    // JavaScript to handle form submissions for snack purchases
    async function buySnack(event, snackName, price, resultId) {
      event.preventDefault(); // Stop page refresh on submit

      // Prepare snack data to send to PHP backend
      const snackDetailsVariableIdentifier = {
        snack: snackName,
        cash: parseFloat(event.target.querySelector('input[id^="cash"]').value.trim()),
        quantity: parseInt(event.target.querySelector('input[id^="qty"]').value.trim()),
        price: price
      };

      try {
        // Send data to backend using Fetch API
        const response = await fetch('api.php?action=buySnack', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(snackDetailsVariableIdentifier)
        });

        // Log the sent data for debugging
        console.log("Sent JSON:", snackDetailsVariableIdentifier);

        // Parse response JSON
        const result = await response.json();

        // Log received data for debugging
        console.log("Received JSON:", result);

        // Display the result message in corresponding result box
        const resultElement = document.getElementById(resultId);
        resultElement.classList.remove('d-none');

        // Handle success case
        if (response.ok && result.success) {
          resultElement.className = 'mt-3 p-3 rounded bg-success bg-opacity-10 border border-success text-center fw-semibold';
          resultElement.style.minHeight = '3.5rem';
          resultElement.innerHTML = 
            `<i class="bi bi-check-circle-fill text-success me-2"></i>${result.message} Change: ₱${result.change.toFixed(2)}`;
        } 
        // Handle API error (e.g. insufficient cash)
        else {
          resultElement.className = 'mt-3 p-3 rounded bg-danger bg-opacity-10 border border-danger text-center fw-semibold';
          resultElement.style.minHeight = '3.5rem';
          resultElement.innerHTML = `<i class="bi bi-x-circle-fill text-danger me-2"></i>${result.error}`;
        }
      } catch (error) {
        // Handle fetch or network error
        const resultElement = document.getElementById(resultId);
        resultElement.classList.remove('d-none');
        resultElement.className = 'mt-3 p-3 rounded bg-warning bg-opacity-10 border border-warning text-center fw-semibold';
        resultElement.style.minHeight = '3.5rem';
        resultElement.innerHTML = '<i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Fetch error: ' + error.message;
      }
    }
  </script>

</body>
</html>
