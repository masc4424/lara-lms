// (function () {
//   const state = {
//     deck: null,
//     current: 0,
//     zoom: 1
//   };

//   const el = {
//     input: document.getElementById("pptxInput"),
//     openBundledBtn: document.getElementById("openBundledBtn"),

//     // controls to KEEP
//     zoomOutBtn: document.getElementById("zoomOutBtn"),
//     zoomInBtn: document.getElementById("zoomInBtn"),
//     zoomLabel: document.getElementById("zoomLabel"),
//     counter: document.getElementById("counter"),
//     prevBtn: document.getElementById("prevBtn"),
//     nextBtn: document.getElementById("nextBtn"),

//     // containers
//     progressBar: document.getElementById("progressBar"),
//     sidebar: document.getElementById("sidebar"),
//     statusBox: document.getElementById("statusBox"),
//     logBox: document.getElementById("logBox"),
//     singleView: document.getElementById("singleView"),
//     scrollView: document.getElementById("scrollView"),
//     slideHost: document.getElementById("slideHost"),

//     // controls to HIDE
//     toggleSidebarBtn: document.getElementById("toggleSidebarBtn"),
//     singleModeBtn: document.getElementById("singleModeBtn"),
//     scrollModeBtn: document.getElementById("scrollModeBtn")
//   };

//   function log(message) {
//     if (el.logBox) el.logBox.textContent = message;
//   }

//   function clamp(num, min, max) {
//     return Math.min(Math.max(num, min), max);
//   }

//   function hideUnusedUI() {
//     // hide sidebar + sidebar button
//     if (el.sidebar) {
//       el.sidebar.classList.add("d-none");
//       el.sidebar.style.display = "none";
//     }
//     if (el.toggleSidebarBtn) {
//       el.toggleSidebarBtn.classList.add("d-none");
//       el.toggleSidebarBtn.style.display = "none";
//     }

//     // hide slide/scroll mode buttons
//     if (el.singleModeBtn) {
//       el.singleModeBtn.classList.add("d-none");
//       el.singleModeBtn.style.display = "none";
//     }
//     if (el.scrollModeBtn) {
//       el.scrollModeBtn.classList.add("d-none");
//       el.scrollModeBtn.style.display = "none";
//     }

//     // hide scroll view fully
//     if (el.scrollView) {
//       el.scrollView.classList.add("hidden", "d-none");
//       el.scrollView.style.display = "none";
//     }

//     // keep only single view
//     if (el.singleView) {
//       el.singleView.classList.remove("hidden", "d-none");
//       el.singleView.style.display = "";
//     }

//     // hide progress bar if you don't want it
//     if (el.progressBar && el.progressBar.parentElement) {
//       el.progressBar.parentElement.style.display = "none";
//     }
//   }

//   function updateTopbar() {
//     const total = state.deck?.slides.length || 0;

//     if (el.counter) {
//       el.counter.textContent = total ? `${state.current + 1} / ${total}` : "0 / 0";
//     }

//     if (el.zoomLabel) {
//       el.zoomLabel.textContent = `${Math.round(state.zoom * 100)}%`;
//     }

//     if (el.prevBtn) {
//       el.prevBtn.disabled = state.current <= 0;
//     }

//     if (el.nextBtn) {
//       el.nextBtn.disabled = !state.deck || state.current >= total - 1;
//     }
//   }

//   function renderSingle() {
//     if (!state.deck || !el.slideHost) return;

//     const slide = state.deck.slides[state.current];

//     el.slideHost.innerHTML = "";
//     el.slideHost.style.overflow = "auto";
//     el.slideHost.style.width = "100%";
//     el.slideHost.style.height = "100%";
//     el.slideHost.style.display = "flex";
//     el.slideHost.style.justifyContent = "center";
//     el.slideHost.style.alignItems = "flex-start";

//     PptxPhase1.renderSlide(slide, el.slideHost, { scale: state.zoom });
//   }

//   function render() {
//     hideUnusedUI();
//     updateTopbar();

//     if (!state.deck) return;
//     renderSingle();
//   }

//   async function openArrayBuffer(arrayBuffer, label) {
//     try {
//       log(`Opening ${label}...`);

//       const deck = await PptxPhase1.parsePptx(arrayBuffer);
//       state.deck = deck;
//       state.current = 0;
//       state.zoom = 1;

//       if (el.statusBox) el.statusBox.classList.add("hidden");
//       if (el.singleView) {
//         el.singleView.classList.remove("hidden", "d-none");
//         el.singleView.style.display = "";
//       }
//       if (el.scrollView) {
//         el.scrollView.classList.add("hidden", "d-none");
//         el.scrollView.style.display = "none";
//       }

//       render();
//       log(`Loaded ${deck.slides.length} slides from ${label}.`);
//     } catch (error) {
//       console.error(error);
//       if (el.statusBox) el.statusBox.classList.remove("hidden");
//       log(`Could not open ${label}.\n\n${error.message}`);
//     }
//   }

//   if (el.input) {
//     el.input.addEventListener("change", async (event) => {
//       const file = event.target.files?.[0];
//       if (!file) return;
//       if (!file.name.toLowerCase().endsWith(".pptx")) {
//         log("Please choose a .pptx file.");
//         return;
//       }
//       await openArrayBuffer(await file.arrayBuffer(), file.name);
//     });
//   }

//   if (el.openBundledBtn) {
//     el.openBundledBtn.addEventListener("click", async () => {
//       try {
//         const res = await fetch("./presentation.pptx");
//         if (!res.ok) {
//           throw new Error("Bundled presentation.pptx could not be fetched. Open from a local server or use the file picker.");
//         }
//         await openArrayBuffer(await res.arrayBuffer(), "presentation.pptx");
//       } catch (error) {
//         log(error.message);
//       }
//     });
//   }

//   window.PptxViewer = {
//     loadFromUrl: async function (url) {
//       try {
//         log("Fetching presentation...");
//         const res = await fetch(url);
//         if (!res.ok) throw new Error("HTTP " + res.status + " — could not fetch: " + url);
//         const filename = url.split("/").pop().split("?")[0] || "presentation.pptx";
//         await openArrayBuffer(await res.arrayBuffer(), filename);
//       } catch (error) {
//         log("Failed to load presentation: " + error.message);
//         console.error(error);
//       }
//     }
//   };

//   const autoUrl = document.getElementById("app")?.dataset?.pptxUrl;
//   if (autoUrl) {
//     window.PptxViewer.loadFromUrl(autoUrl);
//   }

//   if (el.zoomOutBtn) {
//     el.zoomOutBtn.addEventListener("click", () => {
//       state.zoom = clamp(Number((state.zoom - 0.1).toFixed(2)), 0.2, 3);
//       render();
//     });
//   }

//   if (el.zoomInBtn) {
//     el.zoomInBtn.addEventListener("click", () => {
//       state.zoom = clamp(Number((state.zoom + 0.1).toFixed(2)), 0.2, 3);
//       render();
//     });
//   }

//   if (el.prevBtn) {
//     el.prevBtn.addEventListener("click", () => {
//       if (!state.deck) return;
//       state.current = clamp(state.current - 1, 0, state.deck.slides.length - 1);
//       render();
//     });
//   }

//   if (el.nextBtn) {
//     el.nextBtn.addEventListener("click", () => {
//       if (!state.deck) return;
//       state.current = clamp(state.current + 1, 0, state.deck.slides.length - 1);
//       render();
//     });
//   }

//   if (el.zoomLabel) {
//     el.zoomLabel.style.cursor = "pointer";
//     el.zoomLabel.addEventListener("click", () => {
//       state.zoom = 1;
//       render();
//     });
//   }

//   document.addEventListener("keydown", (event) => {
//     if (!state.deck) return;

//     if (event.key === "ArrowRight") {
//       state.current = clamp(state.current + 1, 0, state.deck.slides.length - 1);
//       render();
//     } else if (event.key === "ArrowLeft") {
//       state.current = clamp(state.current - 1, 0, state.deck.slides.length - 1);
//       render();
//     }
//   });

//   hideUnusedUI();
//   log("Ready. Choose a .pptx file to start.");
// })();



(function () {
  const state = {
    deck: null,
    current: 0,
    zoom: 1,
    fitZoom: 1
  };

  const el = {
    input: document.getElementById("pptxInput"),
    openBundledBtn: document.getElementById("openBundledBtn"),
    zoomOutBtn: document.getElementById("zoomOutBtn"),
    zoomInBtn: document.getElementById("zoomInBtn"),
    zoomLabel: document.getElementById("zoomLabel"),
    counter: document.getElementById("counter"),
    prevBtn: document.getElementById("prevBtn"),
    nextBtn: document.getElementById("nextBtn"),
    progressBar: document.getElementById("progressBar"),
    sidebar: document.getElementById("sidebar"),
    statusBox: document.getElementById("statusBox"),
    logBox: document.getElementById("logBox"),
    singleView: document.getElementById("singleView"),
    scrollView: document.getElementById("scrollView"),
    slideHost: document.getElementById("slideHost"),
    toggleSidebarBtn: document.getElementById("toggleSidebarBtn"),
    singleModeBtn: document.getElementById("singleModeBtn"),
    scrollModeBtn: document.getElementById("scrollModeBtn")
  };

  function log(message) {
    if (el.logBox) el.logBox.textContent = message;
  }

  function clamp(num, min, max) {
    return Math.min(Math.max(num, min), max);
  }

  function hideUnusedUI() {
    if (el.sidebar) { el.sidebar.classList.add("d-none"); el.sidebar.style.display = "none"; }
    if (el.toggleSidebarBtn) { el.toggleSidebarBtn.classList.add("d-none"); el.toggleSidebarBtn.style.display = "none"; }
    if (el.singleModeBtn) { el.singleModeBtn.classList.add("d-none"); el.singleModeBtn.style.display = "none"; }
    if (el.scrollModeBtn) { el.scrollModeBtn.classList.add("d-none"); el.scrollModeBtn.style.display = "none"; }
    if (el.scrollView) { el.scrollView.classList.add("hidden", "d-none"); el.scrollView.style.display = "none"; }
    if (el.singleView) { el.singleView.classList.remove("hidden", "d-none"); el.singleView.style.display = ""; }
    if (el.progressBar && el.progressBar.parentElement) el.progressBar.parentElement.style.display = "none";
  }

  // Calculate the zoom that makes the slide fit the container width
  function computeFitZoom() {
    if (!state.deck || !el.slideHost) return 1;
    // Use the parent container width (slideHost's parent or slideHost itself)
    const container = el.slideHost.parentElement || el.slideHost;
    const availW = container.clientWidth || el.slideHost.clientWidth || 900;
    const slideW = state.deck.slideWidth;
    const raw = availW / slideW;
    return Math.min(1, Math.round(raw * 100) / 100); // never scale up beyond 100%
  }

  function updateTopbar() {
    const total = state.deck?.slides.length || 0;
    if (el.counter) el.counter.textContent = total ? `${state.current + 1} / ${total}` : "0 / 0";
    if (el.zoomLabel) el.zoomLabel.textContent = `${Math.round(state.zoom * 100)}%`;
    if (el.prevBtn) el.prevBtn.disabled = state.current <= 0;
    if (el.nextBtn) el.nextBtn.disabled = !state.deck || state.current >= total - 1;
  }

  function applySlideHostScroll() {
    if (!el.slideHost) return;
    // Allow horizontal scroll when slide is wider than container
    el.slideHost.style.overflowX = "auto";
    el.slideHost.style.overflowY = "auto";
    el.slideHost.style.width = "100%";
    el.slideHost.style.height = "100%";
    el.slideHost.style.display = "flex";
    el.slideHost.style.justifyContent = "flex-start"; // left-align so scroll works correctly
    el.slideHost.style.alignItems = "flex-start";
    el.slideHost.style.boxSizing = "border-box";
  }

  function renderSingle() {
    if (!state.deck || !el.slideHost) return;
    const slide = state.deck.slides[state.current];
    el.slideHost.innerHTML = "";
    applySlideHostScroll();
    PptxPhase1.renderSlide(slide, el.slideHost, { scale: state.zoom });
  }

  function render() {
    hideUnusedUI();
    updateTopbar();
    if (!state.deck) return;
    renderSingle();
  }

  async function openArrayBuffer(arrayBuffer, label) {
    try {
      log(`Opening ${label}...`);
      const deck = await PptxPhase1.parsePptx(arrayBuffer);
      state.deck = deck;
      state.current = 0;

      // Calculate fit zoom AFTER deck is loaded (we need slideWidth)
      // Use a short delay to let the DOM settle so clientWidth is accurate
      await new Promise(r => setTimeout(r, 30));
      state.fitZoom = computeFitZoom();
      state.zoom = state.fitZoom; // default to fit

      if (el.statusBox) el.statusBox.classList.add("hidden");
      if (el.singleView) { el.singleView.classList.remove("hidden", "d-none"); el.singleView.style.display = ""; }
      if (el.scrollView) { el.scrollView.classList.add("hidden", "d-none"); el.scrollView.style.display = "none"; }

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
      if (!file.name.toLowerCase().endsWith(".pptx")) { log("Please choose a .pptx file."); return; }
      await openArrayBuffer(await file.arrayBuffer(), file.name);
    });
  }

  if (el.openBundledBtn) {
    el.openBundledBtn.addEventListener("click", async () => {
      try {
        const res = await fetch("./presentation.pptx");
        if (!res.ok) throw new Error("Bundled presentation.pptx could not be fetched.");
        await openArrayBuffer(await res.arrayBuffer(), "presentation.pptx");
      } catch (error) { log(error.message); }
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
  if (autoUrl) window.PptxViewer.loadFromUrl(autoUrl);

  // Zoom out — but never go below 10%
  if (el.zoomOutBtn) {
    el.zoomOutBtn.addEventListener("click", () => {
      state.zoom = clamp(Number((state.zoom - 0.1).toFixed(2)), 0.1, 3);
      render();
    });
  }

  // Zoom in
  if (el.zoomInBtn) {
    el.zoomInBtn.addEventListener("click", () => {
      state.zoom = clamp(Number((state.zoom + 0.1).toFixed(2)), 0.1, 3);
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

  // Click zoom label to reset to fit
  if (el.zoomLabel) {
    el.zoomLabel.style.cursor = "pointer";
    el.zoomLabel.title = "Click to fit slide";
    el.zoomLabel.addEventListener("click", () => {
      state.zoom = state.fitZoom;
      render();
    });
  }

  document.addEventListener("keydown", (event) => {
    if (!state.deck) return;
    if (event.key === "ArrowRight") { state.current = clamp(state.current + 1, 0, state.deck.slides.length - 1); render(); }
    else if (event.key === "ArrowLeft") { state.current = clamp(state.current - 1, 0, state.deck.slides.length - 1); render(); }
  });

  // Recompute fit zoom if window is resized
  window.addEventListener("resize", () => {
    if (!state.deck) return;
    const newFit = computeFitZoom();
    // Only auto-adjust if user was at fit zoom
    if (Math.abs(state.zoom - state.fitZoom) < 0.02) {
      state.zoom = newFit;
    }
    state.fitZoom = newFit;
    render();
  });
  window._pptxAppState = state;

  hideUnusedUI();
  log("Ready. Choose a .pptx file to start.");
})();