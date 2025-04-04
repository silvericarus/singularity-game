<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Singularity</title>
  <link rel="preconnect" href="https://fonts.bunny.net" />
  <link href="https://fonts.bunny.net/css" rel="stylesheet" />
  <link rel="stylesheet" href="./css/styles.css" />
</head>

<body>
  <header>
    <nav>
      <a href="#">Home</a>
      <a href="#">About</a>
      <a href="#">Game</a>
      <a href="#">Contact</a>
    </nav>
  </header>
  <main>
    <div class="terminal">
      <div class="output">
        <p>Welcome to the Singularity</p>
        <p>
          01010011 01110000 01100101 01101101 00100000 01101111 01101101
          01101110<br />
          01100101 01101101 00100000 01100100 01100101 01110011 01100101
          01110010<br />
          01101001 01110100 01100101 00101100 00100000 01110001 01110101
          01101001<br />
          00100000 01101000 01110101 01100011 00100000 01101001 01101110
          01110100<br />
          01110010 01100001 01110100 01101001 01110011
        </p>
      </div>
      <div class="input-line">
        <span class="prompt">$/></span>
        <input type="text" id="cli-input" autofocus autocomplete="off" />
        <div id="output-container"></div>
      </div>
    </div>
  </main>
  <?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  require_once __DIR__ . '/php/parser.php';
  echo parser();
  ?>
</body>
<script>
  document.getElementById('cli-input').addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault(); // Prevent the default form submission behavior

      // Get the input value
      const inputValue = new FormData();
      inputValue.append('cli-input', this.value); // Append the input value to FormData

      if (!inputValue) return; // Do nothing if the input is empty

      // Send the value via POST using fetch
      fetch('./php/parser.php', {
        method: 'POST',
        body: inputValue,
      })
        .then(
          response => {
            if (!response.ok) {
              throw new Error('Network response was not ok');
            }
            return response.text();
          }
        )
        .then(data => {
          let lastLine = this.value;
          this.value = ''; // Clear the input field
          const newLine = document.createElement('div');
          const outputContainer = document.getElementById('output-container');
          newLine.textContent = `> ${lastLine} => ${data}`;
          outputContainer.appendChild(newLine);
        })
        .catch(error => {
          console.error('Error:', error);
          alert("Error: " + error.message);
        });
    }
  });
</script>

</html>