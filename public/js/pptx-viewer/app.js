(function () {
  const state = {
    deck: null,
    current: 0,
    mode: "single",
    zoom: 1,
    sidebarVisible: true
  };

  const el = {
    input: document.getElementById("pptxInput"),
    openBundledBtn: document.getElementById("openBundledBtn"),
    toggleSidebarBtn: document.getElementById("toggleSidebarBtn"),
    singleModeBtn: document.getElementById("singleModeBtn"),
    scrollModeBtn: document.getElementById("scrollModeBtn"),
    zoomOutBtn: document.getElementById("zoomOutBtn"),
    zoomInBtn: document.getElementById("zoomInBtn"),
    zoomLabel: document.getElementById("zoomLabel"),
    counter: document.getElementById("counter"),
    progressBar: document.getElementById("progressBar"),
    sidebar: document.getElementById("sidebar"),
    statusBox: document.getElementById("statusBox"),
    logBox: document.getElementById("logBox"),
    singleView: document.getElementById("singleView"),
    scrollView: document.getElementById("scrollView"),
    slideHost: document.getElementById("slideHost"),
    prevBtn: document.getElementById("prevBtn"),
    nextBtn: document.getElementById("nextBtn")
  };

  function log(message) {
    if (el.logBox) el.logBox.textContent = message;
  }

  function clamp(num, min, max) {
    return Math.min(Math.max(num, min), max);
  }

  function setMode(mode) {
    state.mode = mode;

    if (el.singleModeBtn) {
      el.singleModeBtn.classList.toggle("active", mode === "single");
      el.singleModeBtn.classList.toggle("btn-primary", mode === "single");
      el.singleModeBtn.classList.toggle("btn-outline-primary", mode !== "single");
    }

    if (el.scrollModeBtn) {
      el.scrollModeBtn.classList.toggle("active", mode === "scroll");
      el.scrollModeBtn.classList.toggle("btn-primary", mode === "scroll");
      el.scrollModeBtn.classList.toggle("btn-outline-primary", mode !== "scroll");
    }

    if (el.singleView) el.singleView.classList.toggle("hidden", mode !== "single");
    if (el.scrollView) el.scrollView.classList.toggle("hidden", mode !== "scroll");

    render();
  }

  function updateTopbar() {
    const total = state.deck?.slides.length || 0;

    if (el.counter) {
      el.counter.textContent = total ? `${state.current + 1} / ${total}` : "0 / 0";
    }

    if (el.progressBar) {
      el.progressBar.style.width = total ? `${((state.current + 1) / total) * 100}%` : "0%";
    }

    if (el.zoomLabel) {
      el.zoomLabel.textContent = `${Math.round(state.zoom * 100)}%`;
    }

    if (el.prevBtn) {
      el.prevBtn.disabled = state.current <= 0;
    }

    if (el.nextBtn) {
      el.nextBtn.disabled = !state.deck || state.current >= total - 1;
    }
  }

  function renderSidebar() {
    if (!el.sidebar) return;
    el.sidebar.innerHTML = "";
    if (!state.deck) return;

    state.deck.slides.forEach((slide, index) => {
      const item = document.createElement("div");
      item.className = "thumb" + (index === state.current ? " active" : "") + " border rounded bg-white p-2 mb-2 cursor-pointer";
      item.style.cursor = "pointer";

      item.addEventListener("click", () => {
        state.current = index;
        render();
      });

      const thumbCanvas = PptxPhase1.renderThumbnail(slide, 160);
      thumbCanvas.classList.add("img-fluid", "d-block", "mx-auto");

      const label = document.createElement("div");
      label.className = "thumb-label text-center small mt-2";
      label.textContent = index + 1;

      item.appendChild(thumbCanvas);
      item.appendChild(label);
      el.sidebar.appendChild(item);
    });
  }

  function renderSingle() {
    if (!state.deck || !el.slideHost) return;
    const slide = state.deck.slides[state.current];
    PptxPhase1.renderSlide(slide, el.slideHost, { scale: state.zoom });
  }

  function renderScroll() {
    if (!state.deck || !el.scrollView) return;

    el.scrollView.innerHTML = "";

    state.deck.slides.forEach((slide, index) => {
      const card = document.createElement("div");
      card.className = "scroll-card border rounded bg-white p-2 mb-3";
      card.style.cursor = "pointer";

      card.addEventListener("click", () => {
        state.current = index;
        setMode("single");
      });

      PptxPhase1.renderSlide(
        slide,
        card,
        { scale: Math.min(1, Math.max(0.5, window.innerWidth / (slide.width + 100))) }
      );

      el.scrollView.appendChild(card);
    });
  }

  function render() {
    updateTopbar();
    renderSidebar();

    if (!state.deck) return;

    if (state.mode === "single") {
      renderSingle();
    } else {
      renderScroll();
    }
  }

  async function openArrayBuffer(arrayBuffer, label) {
    try {
      log(`Opening ${label}...`);

      const deck = await PptxPhase1.parsePptx(arrayBuffer);
      state.deck = deck;
      state.current = 0;
      state.zoom = 1;

      if (el.statusBox) el.statusBox.classList.add("hidden");
      if (el.singleView) el.singleView.classList.remove("hidden");
      if (el.scrollView) el.scrollView.classList.add("hidden");

      render();
      log(`Loaded ${deck.slides.length} slides from ${label}.`);
    } catch (error) {
      console.error(error);
      if (el.statusBox) el.statusBox.classList.remove("hidden");
      log(`Could not open ${label}.\n\n${error.message}`);
    }
  }

  if (el.input) {
    el.input.addEventListener("change", async (event) => {
      const file = event.target.files?.[0];
      if (!file) return;
      if (!file.name.toLowerCase().endsWith(".pptx")) {
        log("Please choose a .pptx file.");
        return;
      }
      await openArrayBuffer(await file.arrayBuffer(), file.name);
    });
  }

  if (el.openBundledBtn) {
    el.openBundledBtn.addEventListener("click", async () => {
      try {
        const res = await fetch("./presentation.pptx");
        if (!res.ok) throw new Error("Bundled presentation.pptx could not be fetched. Open from a local server or use the file picker.");
        await openArrayBuffer(await res.arrayBuffer(), "presentation.pptx");
      } catch (error) {
        log(error.message);
      }
    });
  }

  window.PptxViewer = {
    loadFromUrl: async function (url) {
      try {
        log("Fetching presentation...");
        const res = await fetch(url);
        if (!res.ok) throw new Error("HTTP " + res.status + " — could not fetch: " + url);
        const filename = url.split("/").pop().split("?")[0] || "presentation.pptx";
        await openArrayBuffer(await res.arrayBuffer(), filename);
      } catch (error) {
        log("Failed to load presentation: " + error.message);
        console.error(error);
      }
    }
  };

  const autoUrl = document.getElementById("app")?.dataset?.pptxUrl;
  if (autoUrl) {
    window.PptxViewer.loadFromUrl(autoUrl);
  }

  if (el.toggleSidebarBtn && el.sidebar) {
    el.toggleSidebarBtn.addEventListener("click", () => {
      state.sidebarVisible = !state.sidebarVisible;
      el.sidebar.classList.toggle("collapsed", !state.sidebarVisible);
      el.sidebar.classList.toggle("d-none", !state.sidebarVisible);
    });
  }

  if (el.singleModeBtn) {
    el.singleModeBtn.addEventListener("click", () => setMode("single"));
  }

  if (el.scrollModeBtn) {
    el.scrollModeBtn.addEventListener("click", () => setMode("scroll"));
  }

  if (el.zoomOutBtn) {
    el.zoomOutBtn.addEventListener("click", () => {
      state.zoom = clamp(Number((state.zoom - 0.1).toFixed(2)), 0.4, 2);
      render();
    });
  }

  if (el.zoomInBtn) {
    el.zoomInBtn.addEventListener("click", () => {
      state.zoom = clamp(Number((state.zoom + 0.1).toFixed(2)), 0.4, 2);
      render();
    });
  }

  if (el.prevBtn) {
    el.prevBtn.addEventListener("click", () => {
      if (!state.deck) return;
      state.current = clamp(state.current - 1, 0, state.deck.slides.length - 1);
      render();
    });
  }

  if (el.nextBtn) {
    el.nextBtn.addEventListener("click", () => {
      if (!state.deck) return;
      state.current = clamp(state.current + 1, 0, state.deck.slides.length - 1);
      render();
    });
  }

  document.addEventListener("keydown", (event) => {
    if (!state.deck) return;

    if (event.key === "ArrowRight") {
      state.current = clamp(state.current + 1, 0, state.deck.slides.length - 1);
      render();
    } else if (event.key === "ArrowLeft") {
      state.current = clamp(state.current - 1, 0, state.deck.slides.length - 1);
      render();
    }
  });

  log("Ready. Choose a .pptx file to start.");
})();