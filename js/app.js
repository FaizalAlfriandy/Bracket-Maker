/**
 * BracketForge — app.js
 * Single-Elimination Bracket Maker (no database, pure JS)
 */

"use strict";

/* ═══════════════════════════════════════════════
   STATE
═══════════════════════════════════════════════ */
const STATE = {
    tournamentName: "",
    numPlayers: 8,
    players: [],
    rounds: [],       // Array of rounds; each round = array of matches
    totalRounds: 0,
};

/* ═══════════════════════════════════════════════
   DOM REFERENCES
═══════════════════════════════════════════════ */
const $ = (id) => document.getElementById(id);

const DOM = {
    navbar:          $("navbar"),
    hamburger:       $("hamburger"),
    navLinks:        $("navLinks"),
    // Setup
    stepSetup:       $("stepSetup"),
    stepPlayers:     $("stepPlayers"),
    stepBracket:     $("stepBracket"),
    goToPlayers:     $("goToPlayers"),
    backToSetup:     $("backToSetup"),
    shuffleBtn:      $("shuffleBtn"),
    generateBracket: $("generateBracket"),
    playersGrid:     $("playersGrid"),
    playersTitle:    $("playersTitle"),
    // Bracket
    bracketCanvas:       $("bracketCanvas"),
    bracketTitleDisplay: $("bracketTitleDisplay"),
    resetScoresBtn:      $("resetScoresBtn"),
    newBracketBtn:       $("newBracketBtn"),
    printBracketBtn:     $("printBracketBtn"),
    championBox:         $("championBox"),
    championName:        $("championName"),
    championTournament:  $("championTournament"),
    // Inputs
    tournamentName:  $("tournamentName"),
    numPlayers:      $("numPlayers"),
};

/* ═══════════════════════════════════════════════
   INIT
═══════════════════════════════════════════════ */
document.addEventListener("DOMContentLoaded", () => {
    initNavbar();
    initNavActiveScroll();
    bindSetupEvents();
    bindBracketEvents();
    initAOS();

    // If PHP passed data via POST
    if (window.__PHP_BRACKET_DATA__) {
        const d = window.__PHP_BRACKET_DATA__;
        if (d.name) DOM.tournamentName.value = d.name;
        if (d.numPlayers) DOM.numPlayers.value = d.numPlayers;
    }
});

/* ═══════════════════════════════════════════════
   NAVBAR
═══════════════════════════════════════════════ */
function initNavbar() {
    // Scroll shadow
    window.addEventListener("scroll", () => {
        DOM.navbar.classList.toggle("scrolled", window.scrollY > 20);
    });

    // Hamburger
    DOM.hamburger.addEventListener("click", () => {
        const open = DOM.navLinks.classList.toggle("open");
        DOM.hamburger.classList.toggle("open", open);
    });

    // Close mobile menu on link click
    document.querySelectorAll(".nav-link").forEach(link => {
        link.addEventListener("click", () => {
            DOM.navLinks.classList.remove("open");
            DOM.hamburger.classList.remove("open");
        });
    });
}

function initNavActiveScroll() {
    const sections = document.querySelectorAll("section[id]");
    const links    = document.querySelectorAll(".nav-link");

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                links.forEach(l => l.classList.remove("active"));
                const active = document.querySelector(`.nav-link[href="#${entry.target.id}"]`);
                if (active) active.classList.add("active");
            }
        });
    }, { rootMargin: "-40% 0px -55% 0px" });

    sections.forEach(s => observer.observe(s));
}

/* ═══════════════════════════════════════════════
   SETUP EVENTS
═══════════════════════════════════════════════ */
function bindSetupEvents() {
    DOM.goToPlayers.addEventListener("click", goToPlayersStep);
    DOM.backToSetup.addEventListener("click", goToSetupStep);
    DOM.shuffleBtn.addEventListener("click", shufflePlayers);
    DOM.generateBracket.addEventListener("click", handleGenerate);

    const setupForm = document.getElementById("bracketSetupForm");
    if (setupForm) {
        setupForm.addEventListener("submit", (e) => {
            e.preventDefault();
            goToPlayersStep();
        });
    }

    // Live char count feedback
    DOM.tournamentName.addEventListener("input", function () {
        const hint = this.parentElement.querySelector(".form-hint");
        const len  = this.value.length;
        hint.textContent = `${len}/60 karakter`;
        hint.style.color = len > 50 ? "var(--orange)" : "";
    });
}

function goToPlayersStep() {
    const name = DOM.tournamentName.value.trim();
    const num  = parseInt(DOM.numPlayers.value, 10);

    if (!name) {
        shakeElement(DOM.tournamentName);
        DOM.tournamentName.focus();
        return;
    }

    STATE.tournamentName = name;
    STATE.numPlayers     = num;

    // Build player inputs
    DOM.playersTitle.textContent = `Masukkan Nama ${num} Peserta`;
    buildPlayerInputs(num);

    show(DOM.stepSetup, false);
    show(DOM.stepPlayers, true);
    scrollToMaker();
}

function goToSetupStep() {
    show(DOM.stepPlayers, false);
    show(DOM.stepSetup, true);
    scrollToMaker();
}

function buildPlayerInputs(num) {
    DOM.playersGrid.innerHTML = "";
    for (let i = 0; i < num; i++) {
        const wrap  = document.createElement("div");
        wrap.className = "player-input-wrap";

        const seed  = document.createElement("span");
        seed.className = "player-seed";
        seed.textContent = i + 1;

        const input = document.createElement("input");
        input.type        = "text";
        input.placeholder = `Peserta ${i + 1}`;
        input.maxLength   = 30;
        input.dataset.idx = i;
        input.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                const next = DOM.playersGrid.querySelector(`input[data-idx="${i + 1}"]`);
                if (next) next.focus();
                else DOM.generateBracket.click();
            }
        });

        wrap.appendChild(seed);
        wrap.appendChild(input);
        DOM.playersGrid.appendChild(wrap);
    }
    // Focus first
    const first = DOM.playersGrid.querySelector("input");
    if (first) setTimeout(() => first.focus(), 50);
}

function shufflePlayers() {
    const inputs  = [...DOM.playersGrid.querySelectorAll("input")];
    const values  = inputs.map(i => i.value);
    const shuffled = values.sort(() => Math.random() - 0.5);
    inputs.forEach((inp, i) => {
        inp.value = shuffled[i];
        inp.style.transition = "background 0.3s";
        inp.style.background = "rgba(245,166,35,0.12)";
        setTimeout(() => { inp.style.background = ""; }, 500);
    });
}

function handleGenerate() {
    const inputs = [...DOM.playersGrid.querySelectorAll("input")];

    // Collect names, fill blanks
    const players = inputs.map((inp, i) => ({
        id:   i,
        name: inp.value.trim() || `Peserta ${i + 1}`,
        seed: i + 1,
    }));

    STATE.players = players;
    buildBracket();

    show(DOM.stepPlayers, false);
    show(DOM.stepBracket, true);
    scrollToMaker();
}

/* ═══════════════════════════════════════════════
   BRACKET LOGIC
═══════════════════════════════════════════════ */
function buildBracket() {
    const n           = STATE.numPlayers;
    const totalRounds = Math.log2(n);
    STATE.totalRounds = totalRounds;

    // Build round structures
    STATE.rounds = [];

    // Round 1 matches from seeded players
    const r1 = [];
    for (let i = 0; i < n / 2; i++) {
        r1.push({
            id:      `r0m${i}`,
            round:   0,
            matchIdx: i,
            p1:      { ...STATE.players[i * 2],     score: null },
            p2:      { ...STATE.players[i * 2 + 1], score: null },
            winnerId: null,
        });
    }
    STATE.rounds.push(r1);

    // Subsequent rounds (TBD slots)
    for (let r = 1; r < totalRounds; r++) {
        const prevCount = STATE.rounds[r - 1].length;
        const matches   = [];
        for (let i = 0; i < prevCount / 2; i++) {
            matches.push({
                id:      `r${r}m${i}`,
                round:   r,
                matchIdx: i,
                p1:      { id: null, name: "TBD", seed: null, score: null },
                p2:      { id: null, name: "TBD", seed: null, score: null },
                winnerId: null,
            });
        }
        STATE.rounds.push(matches);
    }

    renderBracket();
}

function renderBracket() {
    DOM.bracketCanvas.innerHTML   = "";
    DOM.bracketTitleDisplay.querySelector("span") 
        ? (DOM.bracketTitleDisplay.querySelector("span").textContent = STATE.tournamentName)
        : null;
    DOM.bracketTitleDisplay.innerHTML = `<i class="fas fa-trophy"></i> ${escHtml(STATE.tournamentName)}`;

    const totalRounds = STATE.totalRounds;

    STATE.rounds.forEach((roundMatches, rIdx) => {
        // Round column
        const col = document.createElement("div");
        col.className  = "bracket-round";
        col.dataset.round = rIdx;

        const header = document.createElement("div");
        header.className   = "round-header";
        header.textContent = getRoundName(rIdx, totalRounds);
        col.appendChild(header);

        roundMatches.forEach((match) => {
            const wrapper = document.createElement("div");
            wrapper.className = "match-wrapper";

            const matchEl = buildMatchElement(match);
            wrapper.appendChild(matchEl);
            col.appendChild(wrapper);
        });

        DOM.bracketCanvas.appendChild(col);

        // Add connector column between rounds (not after last)
        if (rIdx < STATE.rounds.length - 1) {
            const conn = buildConnector(roundMatches.length);
            DOM.bracketCanvas.appendChild(conn);
        }
    });

    // Check champion
    checkChampion();
}

function buildMatchElement(match) {
    const el = document.createElement("div");
    el.className    = "match";
    el.dataset.matchId = match.id;

    [match.p1, match.p2].forEach((player, slotIdx) => {
        const slot = document.createElement("div");
        slot.className = "match-slot";
        const isTBD = !player || player.name === "TBD" || player.id === null;

        if (isTBD) {
            slot.classList.add("tbd");
        } else {
            slot.classList.add("clickable");
        }

        if (match.winnerId !== null && !isTBD) {
            if (player.id === match.winnerId) slot.classList.add("winner");
        }

        // Seed badge
        const seedSpan = document.createElement("span");
        seedSpan.className   = "slot-seed";
        seedSpan.textContent = isTBD ? "—" : (player.seed || slotIdx + 1);
        slot.appendChild(seedSpan);

        // Name
        const nameSpan = document.createElement("span");
        nameSpan.className   = "slot-name";
        nameSpan.textContent = isTBD ? "Menunggu..." : player.name;
        slot.appendChild(nameSpan);

        // Score
        const scoreSpan = document.createElement("span");
        scoreSpan.className   = "slot-score";
        scoreSpan.textContent = player.score !== null ? player.score : (isTBD ? "" : "–");
        slot.appendChild(scoreSpan);

        // Click to enter score / pick winner
        if (!isTBD && match.winnerId === null) {
            slot.addEventListener("click", () => openScoreInput(match.id, el));
        }

        el.appendChild(slot);
    });

    return el;
}

function openScoreInput(matchId, matchEl) {
    // Remove existing input row if present
    const existing = matchEl.querySelector(".score-input-row");
    if (existing) { existing.remove(); return; }

    const match = findMatch(matchId);
    if (!match || match.p1.id === null || match.p2.id === null) return;

    const row = document.createElement("div");
    row.className = "score-input-row";

    const in1  = document.createElement("input");
    in1.type   = "number"; in1.min = "0"; in1.max = "999";
    in1.placeholder = "S1"; in1.value = match.p1.score !== null ? match.p1.score : "";
    in1.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            in2.focus();
        }
    });

    const sep  = document.createElement("span"); sep.textContent = "—";

    const in2  = document.createElement("input");
    in2.type   = "number"; in2.min = "0"; in2.max = "999";
    in2.placeholder = "S2"; in2.value = match.p2.score !== null ? match.p2.score : "";
    in2.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            btn.click();
        }
    });

    const btn  = document.createElement("button");
    btn.className   = "btn-confirm";
    btn.textContent = "OK";

    btn.addEventListener("click", () => {
        const s1 = parseInt(in1.value, 10);
        const s2 = parseInt(in2.value, 10);

        if (isNaN(s1) || isNaN(s2)) {
            shakeElement(row); return;
        }
        if (s1 === s2) {
            in1.style.borderColor = "var(--orange)";
            in2.style.borderColor = "var(--orange)";
            return;
        }

        setMatchResult(matchId, s1, s2);
    });

    row.appendChild(in1);
    row.appendChild(sep);
    row.appendChild(in2);
    row.appendChild(btn);
    matchEl.appendChild(row);
    in1.focus();
}

function setMatchResult(matchId, score1, score2) {
    const match = findMatch(matchId);
    if (!match) return;

    match.p1.score = score1;
    match.p2.score = score2;

    const winner = score1 > score2 ? match.p1 : match.p2;
    match.winnerId = winner.id;

    // Advance winner to next round
    const nextRoundIdx = match.round + 1;
    if (nextRoundIdx < STATE.rounds.length) {
        const nextMatchIdx   = Math.floor(match.matchIdx / 2);
        const nextSlot       = match.matchIdx % 2 === 0 ? "p1" : "p2";
        const nextMatch      = STATE.rounds[nextRoundIdx][nextMatchIdx];
        nextMatch[nextSlot]  = { ...winner, score: null };
        nextMatch.winnerId   = null; // reset if previously set
    }

    renderBracket();
}

function buildConnector(matchCount) {
    const col = document.createElement("div");
    col.className = "bracket-connector";
    col.style.width = "32px";
    col.style.flexShrink = "0";
    // Visual SVG connectors drawn with CSS background
    return col;
}

function checkChampion() {
    const lastRound = STATE.rounds[STATE.rounds.length - 1];
    if (!lastRound || lastRound.length !== 1) return;

    const finalMatch = lastRound[0];
    if (finalMatch.winnerId === null) {
        DOM.championBox.classList.add("hidden");
        return;
    }

    const champ = [finalMatch.p1, finalMatch.p2].find(p => p.id === finalMatch.winnerId);
    if (champ) {
        DOM.championName.textContent       = champ.name;
        DOM.championTournament.textContent = `🏆 ${STATE.tournamentName}`;
        DOM.championBox.classList.remove("hidden");
    }
}

function findMatch(matchId) {
    for (const round of STATE.rounds) {
        const found = round.find(m => m.id === matchId);
        if (found) return found;
    }
    return null;
}

function getRoundName(rIdx, total) {
    const remaining = total - rIdx;
    if (remaining === 1) return "Final";
    if (remaining === 2) return "Semifinal";
    if (remaining === 3) return "Perempat Final";
    return `Babak ${rIdx + 1}`;
}

/* ═══════════════════════════════════════════════
   BRACKET TOOLBAR EVENTS
═══════════════════════════════════════════════ */
function bindBracketEvents() {
    DOM.resetScoresBtn.addEventListener("click", () => {
        if (!confirm("Reset semua skor? Progres bracket akan hilang.")) return;
        buildBracket();
    });

    DOM.newBracketBtn.addEventListener("click", () => {
        if (!confirm("Buat bracket baru? Data saat ini akan hilang.")) return;
        resetAll();
    });

    DOM.printBracketBtn.addEventListener("click", () => {
        window.print();
    });
}

function resetAll() {
    STATE.tournamentName = "";
    STATE.numPlayers     = 8;
    STATE.players        = [];
    STATE.rounds         = [];

    DOM.tournamentName.value = "";
    DOM.numPlayers.value     = "8";

    show(DOM.stepBracket, false);
    show(DOM.stepPlayers, false);
    show(DOM.stepSetup, true);
    DOM.championBox.classList.add("hidden");
    scrollToMaker();
}

/* ═══════════════════════════════════════════════
   SIMPLE AOS (Animate On Scroll)
═══════════════════════════════════════════════ */
function initAOS() {
    const cards = document.querySelectorAll("[data-aos]");
    if (!cards.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.aosDelay || 0;
                setTimeout(() => {
                    entry.target.style.opacity   = "1";
                    entry.target.style.transform = "translateY(0)";
                }, parseInt(delay));
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(card => {
        card.style.opacity    = "0";
        card.style.transform  = "translateY(30px)";
        card.style.transition = "opacity 0.55s ease, transform 0.55s ease";
        observer.observe(card);
    });
}

/* ═══════════════════════════════════════════════
   HELPERS
═══════════════════════════════════════════════ */
function show(el, visible) {
    if (visible) el.classList.remove("hidden");
    else         el.classList.add("hidden");
}

function scrollToMaker() {
    setTimeout(() => {
        document.getElementById("maker")
            .scrollIntoView({ behavior: "smooth", block: "start" });
    }, 80);
}

function shakeElement(el) {
    el.style.animation = "none";
    el.style.borderColor = "var(--orange)";
    el.offsetHeight; // reflow
    el.style.animation = "shake 0.4s ease";
    el.addEventListener("animationend", () => {
        el.style.animation   = "";
        el.style.borderColor = "";
    }, { once: true });
}

function escHtml(str) {
    return str
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

// Shake keyframe injected once
(function injectShakeKeyframe() {
    const style = document.createElement("style");
    style.textContent = `
    @keyframes shake {
      0%,100%{ transform: translateX(0); }
      20%    { transform: translateX(-6px); }
      40%    { transform: translateX(6px); }
      60%    { transform: translateX(-4px); }
      80%    { transform: translateX(4px); }
    }`;
    document.head.appendChild(style);
})();
