
Action: file_editor create /app/decision-roulette/assets/script.js --file-text "/**
 * assets/script.js
 * ----------------
 * Handles the SPIN button:
 * 1. Reads options from textarea
 * 2. Sends them to spin.php (which picks the winner)
 * 3. Animates a scrolling strip, landing on the winner
 */

const spinBtn     = document.getElementById('spinBtn');
const optionsBox  = document.getElementById('optionsInput');
const rouletteBox = document.getElementById('rouletteBox');
const track       = document.getElementById('rouletteTrack');
const winnerBox   = document.getElementById('winnerBox');

spinBtn.addEventListener('click', async () => {
    // 1. Parse textarea into a clean array of options
    const options = optionsBox.value
        .split('\n')
        .map(o => o.trim())
        .filter(o => o.length > 0);

    if (options.length < 2 || options.length > 10) {
        alert('Please enter between 2 and 10 options (one per line).');
        return;
    }

    // 2. Ask the server who the winner is
    spinBtn.disabled = true;
    spinBtn.textContent = 'Spinning…';
    winnerBox.style.display = 'none';

    const res  = await fetch('spin.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ options })
    });
    const data = await res.json();

    if (data.error) {
        alert(data.error);
        spinBtn.disabled = false;
        spinBtn.textContent = 'SPIN 🎰';
        return;
    }

    // 3. Build a long strip: repeat options many times,
    //    end with the actual winner so the animation \"lands\" on it.
    const REPEATS = 8;               // how many cycles before landing
    const strip   = [];
    for (let i = 0; i < REPEATS; i++) strip.push(...data.options);
    strip.push(data.winner);         // final = winner

    // Render the strip
    track.innerHTML = strip
        .map(item => `<div class=\"roulette-item\">${item}</div>`)
        .join('');

    rouletteBox.style.display = 'block';

    // 4. Animate: each item is 300px wide.
    //    Move track left so the LAST item ends in the window.
    const itemWidth = 300;
    const finalX    = -(strip.length - 1) * itemWidth;

    // reset first (in case user spins again)
    track.style.transition = 'none';
    track.style.transform  = 'translateX(0)';

    // force reflow, then apply animated transform
    void track.offsetWidth;
    track.style.transition = 'transform 4s cubic-bezier(.17,.67,.18,1)';
    track.style.transform  = `translateX(${finalX}px)`;

    // 5. When animation ends, show the winner banner
    setTimeout(() => {
        winnerBox.textContent  = `🏆 Winner: ${data.winner}`;
        winnerBox.style.display = 'block';
        spinBtn.disabled        = false;
        spinBtn.textContent     = 'SPIN AGAIN 🎰';
    }, 4100);
});
"
Observation: Create successful: /app/decision-roulette/assets/script.js