<?php
/*
Plugin Name: Couple Name Combiner
Plugin URI: https://couplenamecombination.net//
Description: Combines two names into unique combinations for fun or creative use. Use the shortcode [couple_name_combiner] to display the tool on any page or post.
Version: 1.0
Author URI: https://couplenamecombination.net/
*/

function couple_name_combiner_shortcode() {
    ob_start(); // Start output buffering to capture the HTML output
    ?>
    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: transparent;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      display: flex;
    }

    .container {
      background: #fff;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 90%;
      max-width: 700px;
      text-align: center;
      border-radius: 10px;
    }

    /* Blue containers inside main box */
    .inner-top,
    .inner-bottom {
      background-color: transparent;
      color: white;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-weight: bold;
    }

    .inner-bottom {
      margin-top: 15px;
      margin-bottom: 0;
    }

    .input-row {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      justify-content: center;
      flex-wrap: wrap;
    }

    input {
      flex: 1;
      min-width: 140px;
      padding: 10px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
      outline: none;
    }

    button {
      padding: 10px 20px;
      font-size: 16px;
      color: white;
      background: #007bff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      flex-shrink: 0;
    }

    button:hover {
      background: #0056b3;
    }

    .slider-container {
      margin: 20px 0;
      text-align: center;
      visibility: hidden;
      opacity: 0;
      transition: opacity 0.3s ease-in-out;
    }

    .slider {
      width: 100%;
      max-width: 300px;
      -webkit-appearance: none;
      appearance: none;
      height: 6px;
      background: #ddd;
      border-radius: 3px;
      outline: none;
    }

    .slider::-webkit-slider-thumb {
      -webkit-appearance: none;
      appearance: none;
      width: 20px;
      height: 20px;
      background: #007bff;
      border-radius: 50%;
      cursor: pointer;
    }

    .results {
      margin-top: 20px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .result-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
      padding: 5px 0;
      transition: transform 0.3s, background-color 0.3s;
    }

    .result-item:hover {
      background: #e0f7fa;
      border-radius: 5px;
      padding: 10px;
      transform: translateY(-3px);
    }

    .star-icon {
      font-size: 18px;
      color: #f1c40f;
      cursor: pointer;
    }

    .copy-icon {
      font-size: 18px;
      cursor: pointer;
    }

    .copied-label {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: #e0f7fa;
      color: green;
      font-size: 12px;
      font-weight: bold;
      padding: 3px 6px;
      border-radius: 3px;
      display: none;
    }

    .result-item.copied .copied-label {
      display: block;
    }

    .buttons-row {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    @media (max-width: 600px) {
      .results {
        grid-template-columns: repeat(2, 1fr);
      }

      button {
        width: 100%;
        padding: 10px;
        font-size: 14px;
      }

      input {
        font-size: 14px;
        padding: 8px;
      }

      .input-row {
        gap: 5px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="inner-top">
      <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9766410155790142"
     crossorigin="anonymous"></script>
<!-- top tool -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-9766410155790142"
     data-ad-slot="8211854519"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
    </div>

    <div class="input-row">
      <input type="text" id="name1" placeholder="Enter Name 1">
      <input type="text" id="name2" placeholder="Enter Name 2">
      <button onclick="startTimer()">Combine Names</button>
    </div>

    <div class="slider-container" id="slider-container">
      <input type="range" id="processingSlider" min="0" max="100" value="0" class="slider" disabled>
    </div>

    <div class="results" id="results"></div>

    <div class="buttons-row" id="action-buttons" style="display: none;">
      <button onclick="clearAll()">Clear</button>
      <button onclick="startTimer()">Combine Again</button>
    </div>

    <div class="inner-bottom">
      <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9766410155790142"
     crossorigin="anonymous"></script>
<!-- top tool -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-9766410155790142"
     data-ad-slot="8211854519"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
    </div>
  </div>

  <script>
    function startTimer() {
      const name1 = document.getElementById("name1").value.trim();
      const name2 = document.getElementById("name2").value.trim();
      const resultsDiv = document.getElementById("results");
      const sliderContainer = document.getElementById("slider-container");
      const slider = document.getElementById("processingSlider");
      const actionButtons = document.getElementById("action-buttons");

      if (!name1 || !name2) {
        resultsDiv.innerHTML = '<p style="color: red;">Please enter both names!</p>';
        return;
      }

      sliderContainer.style.visibility = "visible";
      sliderContainer.style.opacity = "1";
      slider.value = 0;
      resultsDiv.innerHTML = "";
      actionButtons.style.display = "none";

      let startTime = null;
      function animateSlider(timestamp) {
        if (!startTime) startTime = timestamp;
        const elapsed = timestamp - startTime;
        const progress = Math.min((elapsed / 5000) * 100, 100);
        slider.value = progress;

        if (progress < 100) {
          requestAnimationFrame(animateSlider);
        } else {
          sliderContainer.style.visibility = "hidden";
          sliderContainer.style.opacity = "0";
          generateNames(name1, name2);
          actionButtons.style.display = "flex";
        }
      }

      requestAnimationFrame(animateSlider);
    }

    function generateNames(name1, name2) {
      const resultsDiv = document.getElementById("results");
      const combinedNames = mixNames(name1, name2, 9);

      resultsDiv.innerHTML = "";
      combinedNames.forEach((name) => {
        const div = document.createElement("div");
        div.className = "result-item";

        const nameSpan = document.createElement("span");
        nameSpan.textContent = name;

        const starIcon = document.createElement("span");
        starIcon.className = "star-icon";
        starIcon.innerHTML = "&#9733;";
        starIcon.title = "Save this name";

        const copyIcon = document.createElement("span");
        copyIcon.className = "copy-icon";
        copyIcon.innerHTML = "&#128203;";
        copyIcon.title = "Copy to clipboard";
        copyIcon.onclick = () => copyToClipboard(name, div);

        const copiedLabel = document.createElement("div");
        copiedLabel.className = "copied-label";
        copiedLabel.textContent = "Copied";

        div.appendChild(nameSpan);
        div.appendChild(starIcon);
        div.appendChild(copyIcon);
        div.appendChild(copiedLabel);
        resultsDiv.appendChild(div);
      });
    }

    function mixNames(name1, name2, count) {
      const results = [];
      for (let i = 0; i < count; i++) {
        const part1 = name1.slice(0, Math.random() * name1.length).toLowerCase();
        const part2 = name2.slice(0, Math.random() * name2.length).toUpperCase();
        results.push((part1 + part2).charAt(0).toUpperCase() + (part1 + part2).slice(1));
      }
      return [...new Set(results)].slice(0, count);
    }

    function copyToClipboard(name, element) {
      navigator.clipboard.writeText(name).then(() => {
        const copiedLabel = element.querySelector(".copied-label");
        element.classList.add("copied");
        setTimeout(() => {
          element.classList.remove("copied");
        }, 1000);
      });
    }

    function clearAll() {
      document.getElementById("name1").value = "";
      document.getElementById("name2").value = "";
      document.getElementById("results").innerHTML = "";
      document.getElementById("action-buttons").style.display = "none";
    }
  </script>
</body>
</html>
    <?php
    return ob_get_clean(); // End output buffering and return the output
}

add_shortcode('couple_name_combiner', 'couple_name_combiner_shortcode');
?>