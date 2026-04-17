(function () {
  const NS = {
    a: "http://schemas.openxmlformats.org/drawingml/2006/main",
    p: "http://schemas.openxmlformats.org/presentationml/2006/main",
    r: "http://schemas.openxmlformats.org/officeDocument/2006/relationships",
    relPkg: "http://schemas.openxmlformats.org/package/2006/relationships"
  };

  const EMU_PER_PX = 9525;

  function parseXml(xmlText) {
    return new DOMParser().parseFromString(xmlText, "application/xml");
  }

  function qsa(node, selector) {
    return Array.from(node.querySelectorAll(selector));
  }

  function first(node, selectors) {
    if (!node) return null;
    for (const sel of selectors) {
      const found = node.querySelector(sel);
      if (found) return found;
    }
    return null;
  }

  function directChildren(node, selectors) {
    if (!node) return [];
    const matcher = selectors.join(",");
    return Array.from(node.children).filter(child => child.matches(matcher));
  }

  function resolvePath(baseDir, target) {
    if (!target) return target;
    if (/^[a-z]+:\/\//i.test(target)) return target;

    const cleanBase = baseDir ? baseDir.split("/").filter(Boolean) : [];
    const parts = String(target).split("/");

    for (const part of parts) {
      if (!part || part === ".") continue;
      if (part === "..") cleanBase.pop();
      else cleanBase.push(part);
    }
    return cleanBase.join("/");
  }

  function parseRelationships(xmlText, baseDir) {
    const doc = parseXml(xmlText);
    const rels = new Map();

    qsa(doc, "Relationship").forEach(rel => {
      const id = rel.getAttribute("Id");
      const target = rel.getAttribute("Target") || "";
      rels.set(id, {
        target: resolvePath(baseDir, target),
        type: rel.getAttribute("Type") || ""
      });
    });

    return rels;
  }

  function emuToPx(value) {
    return Math.round(Number(value || 0) / EMU_PER_PX);
  }

  function clamp(num, min, max) {
    return Math.min(Math.max(num, min), max);
  }

  function applyLum(hex, lumMod, lumOff) {
    if (!hex) return hex;
    const rgb = hexToRgb(hex);
    if (!rgb) return hex;

    let { r, g, b } = rgb;

    if (lumMod != null) {
      const mod = Number(lumMod) / 100000;
      r = Math.round(r * mod);
      g = Math.round(g * mod);
      b = Math.round(b * mod);
    }

    if (lumOff != null) {
      const off = 255 * (Number(lumOff) / 100000);
      r = Math.round(r + off);
      g = Math.round(g + off);
      b = Math.round(b + off);
    }

    return rgbToHex(clamp(r, 0, 255), clamp(g, 0, 255), clamp(b, 0, 255));
  }

  function hexToRgb(hex) {
    if (!hex) return null;
    const normalized = hex.replace("#", "").trim();
    if (normalized.length !== 6) return null;
    return {
      r: parseInt(normalized.slice(0, 2), 16),
      g: parseInt(normalized.slice(2, 4), 16),
      b: parseInt(normalized.slice(4, 6), 16)
    };
  }

  function rgbToHex(r, g, b) {
    return (
      "#" +
      [r, g, b]
        .map(v => Number(v).toString(16).padStart(2, "0"))
        .join("")
        .toUpperCase()
    );
  }

  function schemeKeyNormalize(val) {
    const map = {
      bg1: "lt1",
      tx1: "dk1",
      bg2: "lt2",
      tx2: "dk2"
    };
    return map[val] || val;
  }

  function parseThemeColorMap(themeDoc) {
    const scheme = first(themeDoc, ["a\\:clrScheme", "clrScheme"]);
    const out = {};

    if (!scheme) return out;

    Array.from(scheme.children).forEach(node => {
      const key = node.localName;
      const colorNode = first(node, ["a\\:srgbClr", "srgbClr", "a\\:sysClr", "sysClr"]);
      if (!colorNode) return;

      let color = null;
      if (colorNode.localName === "srgbClr") {
        color = colorNode.getAttribute("val");
      } else if (colorNode.localName === "sysClr") {
        color = colorNode.getAttribute("lastClr");
      }

      if (color) out[key] = "#" + color.toUpperCase();
    });

    return out;
  }

  function parseColor(node, themeColors = {}, fallback = null) {
    if (!node) return fallback;

    const srgb = first(node, ["a\\:srgbClr", "srgbClr"]);
    if (srgb?.getAttribute("val")) {
      return "#" + srgb.getAttribute("val").toUpperCase();
    }

    const sys = first(node, ["a\\:sysClr", "sysClr"]);
    if (sys?.getAttribute("lastClr")) {
      return "#" + sys.getAttribute("lastClr").toUpperCase();
    }

    const scheme = first(node, ["a\\:schemeClr", "schemeClr"]);
    if (scheme?.getAttribute("val")) {
      const key = schemeKeyNormalize(scheme.getAttribute("val"));
      let color = themeColors[key] || fallback;
      if (!color) return color;

      const lumMod = first(scheme, ["a\\:lumMod", "lumMod"])?.getAttribute("val");
      const lumOff = first(scheme, ["a\\:lumOff", "lumOff"])?.getAttribute("val");
      color = applyLum(color, lumMod, lumOff);

      return color;
    }

    const prst = first(node, ["a\\:prstClr", "prstClr"]);
    if (prst?.getAttribute("val")) {
      const preset = prst.getAttribute("val").toLowerCase();
      const presetMap = {
        black: "#000000",
        white: "#FFFFFF",
        red: "#FF0000",
        blue: "#0000FF",
        green: "#008000",
        yellow: "#FFFF00",
        gray: "#808080",
        grey: "#808080",
        orange: "#FFA500"
      };
      return presetMap[preset] || fallback;
    }

    return fallback;
  }

  function getXfrm(node) {
    const xfrm = first(node, ["a\\:xfrm", "p\\:xfrm", "xfrm"]);
    const off = first(xfrm || node, ["a\\:off", "off"]);
    const ext = first(xfrm || node, ["a\\:ext", "ext"]);

    if (!off || !ext) return null;

    return {
      x: emuToPx(off.getAttribute("x")),
      y: emuToPx(off.getAttribute("y")),
      w: emuToPx(ext.getAttribute("cx")),
      h: emuToPx(ext.getAttribute("cy"))
    };
  }

  function parseSolidFillColor(node, themeColors = {}, fallback = null) {
    const solidFill = first(node, ["a\\:solidFill", "solidFill"]);
    if (!solidFill) return fallback;
    return parseColor(solidFill, themeColors, fallback);
  }

  function getShapeFill(sp, themeColors, inheritedFill = null) {
    const spPr = first(sp, ["p\\:spPr", "spPr"]);
    if (!spPr) return inheritedFill;

    const noFill = first(spPr, ["a\\:noFill", "noFill"]);
    if (noFill) return null;

    const fillColor = parseSolidFillColor(spPr, themeColors, null);
    if (fillColor) return fillColor;

    return inheritedFill;
  }

  function parseParagraphAlign(pPr) {
    if (!pPr) return null;
    const algn = pPr.getAttribute("algn");
    if (algn === "ctr") return "center";
    if (algn === "r") return "right";
    if (algn === "just") return "justify";
    return "left";
  }

  function mergeStyle(base, extra) {
    return Object.assign({}, base || {}, extra || {});
  }

  function parseRunStyle(runNode, shapeNode, themeColors, inherited = {}) {
    const style = Object.assign({}, inherited);

    const rPr = first(runNode, ["a\\:rPr", "rPr"]);
    const defRPr =
      first(shapeNode, [
        "a\\:lstStyle a\\:defPPr a\\:defRPr",
        "lstStyle defPPr defRPr",
        "a\\:defRPr",
        "defRPr"
      ]) || null;

    const sourceRPr = rPr || defRPr;

    if (sourceRPr) {
      const sz = sourceRPr.getAttribute("sz");
      if (sz) style.fontSize = Math.max(10, Math.round(Number(sz) / 100));

      if (sourceRPr.getAttribute("b") === "1") style.fontWeight = "700";
      if (sourceRPr.getAttribute("i") === "1") style.fontStyle = "italic";
      if (sourceRPr.getAttribute("u") && sourceRPr.getAttribute("u") !== "none") style.textDecoration = "underline";

      const latin = first(sourceRPr, ["a\\:latin", "latin"]);
      if (latin?.getAttribute("typeface")) style.fontFamily = latin.getAttribute("typeface");

      const color = parseColor(sourceRPr, themeColors, null) || parseSolidFillColor(sourceRPr, themeColors, null);
      if (color) style.color = color;
    }

    const shapeTextColor = parseSolidFillColor(shapeNode, themeColors, null);
    if (!style.color && shapeTextColor) style.color = shapeTextColor;

    return style;
  }

  function parseTextRuns(txBody, shapeNode, themeColors) {
    if (!txBody) return [];

    const paragraphs = directChildren(txBody, ["a\\:p", "p"]);
    const runs = [];

    for (const p of paragraphs) {
      const pPr = first(p, ["a\\:pPr", "pPr"]);
      const paraAlign = parseParagraphAlign(pPr) || "left";

      const children = Array.from(p.children);
      for (const child of children) {
        const ln = child.localName;

        if (ln === "r") {
          const t = first(child, ["a\\:t", "t"]);
          if (!t) continue;

          runs.push({
            text: t.textContent || "",
            style: parseRunStyle(child, shapeNode, themeColors, { textAlign: paraAlign })
          });
        } else if (ln === "br") {
          runs.push({
            text: "\n",
            style: { textAlign: paraAlign }
          });
        } else if (ln === "fld") {
          const t = first(child, ["a\\:t", "t"]);
          if (!t) continue;
          runs.push({
            text: t.textContent || "",
            style: parseRunStyle(child, shapeNode, themeColors, { textAlign: paraAlign })
          });
        }
      }

      runs.push({
        text: "\n",
        style: { textAlign: paraAlign }
      });
    }

    if (runs.length && runs[runs.length - 1].text === "\n") {
      runs.pop();
    }

    return runs;
  }

  function textContentFromRuns(runs) {
    return runs.map(r => r.text).join("").trim();
  }

  function getShapeTextBoxStyle(sp, themeColors) {
    const txBody = first(sp, ["p\\:txBody", "txBody"]);
    const bodyPr = first(txBody, ["a\\:bodyPr", "bodyPr"]);

    const style = {};

    if (bodyPr) {
      const anchor = bodyPr.getAttribute("anchor");
      if (anchor === "ctr") style.justifyContent = "center";
      else if (anchor === "b") style.justifyContent = "flex-end";
      else style.justifyContent = "flex-start";

      const lIns = bodyPr.getAttribute("lIns");
      const rIns = bodyPr.getAttribute("rIns");
      const tIns = bodyPr.getAttribute("tIns");
      const bIns = bodyPr.getAttribute("bIns");

      style.paddingLeft = lIns ? `${emuToPx(lIns)}px` : "2px";
      style.paddingRight = rIns ? `${emuToPx(rIns)}px` : "2px";
      style.paddingTop = tIns ? `${emuToPx(tIns)}px` : "2px";
      style.paddingBottom = bIns ? `${emuToPx(bIns)}px` : "2px";
    }

    const fill = getShapeFill(sp, themeColors, null);
    if (fill) style.background = fill;

    return style;
  }

  function parseBackgroundFromNode(node, themeColors) {
    if (!node) return null;

    const bgPr = first(node, ["p\\:bgPr", "bgPr"]);
    if (!bgPr) return null;

    const noFill = first(bgPr, ["a\\:noFill", "noFill"]);
    if (noFill) return null;

    const fill = parseSolidFillColor(bgPr, themeColors, null);
    if (fill) return fill;

    return null;
  }

  async function loadTheme(zip) {
    const themePath = "ppt/theme/theme1.xml";
    if (!zip.has(themePath)) {
      return { doc: null, colors: {} };
    }
    const doc = parseXml(await zip.getText(themePath));
    return {
      doc,
      colors: parseThemeColorMap(doc)
    };
  }

  async function parsePptx(arrayBuffer) {
    const zip = await new SimpleZipReader(arrayBuffer).load();

    const theme = await loadTheme(zip);

    const presentationXml = await zip.getText("ppt/presentation.xml");
    const presentationDoc = parseXml(presentationXml);

    const presRelsXml = await zip.getText("ppt/_rels/presentation.xml.rels");
    const presRels = parseRelationships(presRelsXml, "ppt");

    const sldSz = first(presentationDoc, ["p\\:sldSz", "sldSz"]);
    const slideWidth = emuToPx(sldSz?.getAttribute("cx") || 12192000);
    const slideHeight = emuToPx(sldSz?.getAttribute("cy") || 6858000);

    const slideIdNodes = qsa(presentationDoc, "p\\:sldId, sldId");
    const slidePaths = slideIdNodes
      .map(node => node.getAttribute("r:id"))
      .map(rid => presRels.get(rid)?.target)
      .filter(Boolean);

    const slides = [];

    for (let index = 0; index < slidePaths.length; index++) {
      const slidePath = slidePaths[index];
      const slideXml = await zip.getText(slidePath);
      const slideDoc = parseXml(slideXml);

      const relsPath = slidePath.replace("ppt/slides/", "ppt/slides/_rels/") + ".rels";
      const slideRels = zip.has(relsPath)
        ? parseRelationships(await zip.getText(relsPath), "ppt/slides")
        : new Map();

      let layoutDoc = null;
      let layoutRels = new Map();
      let masterDoc = null;

      const layoutRelId = first(slideDoc, ["p\\:sld", "sld"]) ? null : null;
      const slideLayoutRel = Array.from(slideRels.values()).find(r => /slideLayout/i.test(r.type));

      if (slideLayoutRel?.target && zip.has(slideLayoutRel.target)) {
        layoutDoc = parseXml(await zip.getText(slideLayoutRel.target));

        const layoutRelsPath = slideLayoutRel.target.replace("ppt/slideLayouts/", "ppt/slideLayouts/_rels/") + ".rels";
        if (zip.has(layoutRelsPath)) {
          layoutRels = parseRelationships(await zip.getText(layoutRelsPath), "ppt/slideLayouts");
        }

        const masterRel = Array.from(layoutRels.values()).find(r => /slideMaster/i.test(r.type));
        if (masterRel?.target && zip.has(masterRel.target)) {
          masterDoc = parseXml(await zip.getText(masterRel.target));
        }
      }

      const background =
        parseBackgroundFromNode(first(slideDoc, ["p\\:cSld", "cSld"]), theme.colors) ??
        parseBackgroundFromNode(first(layoutDoc, ["p\\:cSld", "cSld"]), theme.colors) ??
        parseBackgroundFromNode(first(masterDoc, ["p\\:cSld", "cSld"]), theme.colors) ??
        "#FFFFFF";

      const elements = [];

      const spTree = first(slideDoc, ["p\\:spTree", "spTree"]);
      const nodes = spTree ? Array.from(spTree.children) : [];

      for (const node of nodes) {
        const local = node.localName;

        if (local === "sp") {
          const xfrm = getXfrm(node);
          if (!xfrm) continue;

          const txBody = first(node, ["p\\:txBody", "txBody"]);
          const runs = parseTextRuns(txBody, node, theme.colors);
          const text = textContentFromRuns(runs);
          const fill = getShapeFill(node, theme.colors, null);

          if (fill) {
            elements.push({
              type: "shape",
              shapeType: "rect",
              x: xfrm.x,
              y: xfrm.y,
              w: xfrm.w,
              h: xfrm.h,
              fill
            });
          }

          if (text) {
            const textBoxStyle = getShapeTextBoxStyle(node, theme.colors);
            elements.push({
              type: "text",
              x: xfrm.x,
              y: xfrm.y,
              w: xfrm.w,
              h: xfrm.h,
              text,
              runs,
              boxStyle: textBoxStyle
            });
          }
        }

        if (local === "pic") {
          const xfrm = getXfrm(node);
          const blip = first(node, ["a\\:blip", "blip"]);
          const relId = blip?.getAttribute("r:embed");
          const imagePath = relId ? slideRels.get(relId)?.target : null;

          if (!xfrm || !imagePath) continue;

          elements.push({
            type: "image",
            x: xfrm.x,
            y: xfrm.y,
            w: xfrm.w,
            h: xfrm.h,
            src: await zip.getBlobUrl(imagePath)
          });
        }
      }

      const titleCandidate = elements.find(
        el => el.type === "text" && el.text && el.text.length < 180
      );

      slides.push({
        index,
        path: slidePath,
        title: titleCandidate?.text || `Slide ${index + 1}`,
        width: slideWidth,
        height: slideHeight,
        background,
        elements
      });
    }

    return {
      slideWidth,
      slideHeight,
      slides,
      themeColors: theme.colors,
      zip
    };
  }

  function renderRunsInto(container, runs) {
    let line = document.createElement("div");
    line.style.display = "block";
    line.style.width = "100%";
    container.appendChild(line);

    for (const run of runs) {
      if (run.text === "\n") {
        line = document.createElement("div");
        line.style.display = "block";
        line.style.width = "100%";
        container.appendChild(line);
        continue;
      }

      const span = document.createElement("span");
      span.textContent = run.text;

      if (run.style.fontSize) span.style.fontSize = `${run.style.fontSize}px`;
      if (run.style.fontWeight) span.style.fontWeight = run.style.fontWeight;
      if (run.style.fontStyle) span.style.fontStyle = run.style.fontStyle;
      if (run.style.textDecoration) span.style.textDecoration = run.style.textDecoration;
      if (run.style.fontFamily) span.style.fontFamily = run.style.fontFamily;
      if (run.style.color) span.style.color = run.style.color;

      line.style.textAlign = run.style.textAlign || "left";
      line.appendChild(span);
    }
  }

  function renderSlide(slide, mount, options = {}) {
    const scale = options.scale || 1;

    mount.innerHTML = "";

    const host = document.createElement("div");
    host.className = "slide-host";
    host.style.width = `${slide.width}px`;
    host.style.height = `${slide.height}px`;
    host.style.transform = `scale(${scale})`;
    host.style.transformOrigin = "top center";
    host.style.position = "relative";

    const canvas = document.createElement("div");
    canvas.className = "slide-canvas";
    canvas.style.position = "relative";
    canvas.style.width = `${slide.width}px`;
    canvas.style.height = `${slide.height}px`;
    canvas.style.background = slide.background || "#FFFFFF";
    canvas.style.overflow = "hidden";

    const layer = document.createElement("div");
    layer.className = "slide-layer";
    layer.style.position = "relative";
    layer.style.width = "100%";
    layer.style.height = "100%";

    for (const el of slide.elements) {
      if (el.type === "shape") {
        const div = document.createElement("div");
        div.className = "slide-shape";
        div.style.position = "absolute";
        div.style.left = `${el.x}px`;
        div.style.top = `${el.y}px`;
        div.style.width = `${el.w}px`;
        div.style.height = `${el.h}px`;
        div.style.background = el.fill || "transparent";
        layer.appendChild(div);
      }

      if (el.type === "text") {
        const div = document.createElement("div");
        div.className = "slide-text";
        div.style.position = "absolute";
        div.style.left = `${el.x}px`;
        div.style.top = `${el.y}px`;
        div.style.width = `${el.w}px`;
        div.style.height = `${el.h}px`;
        div.style.display = "flex";
        div.style.flexDirection = "column";
        div.style.justifyContent = el.boxStyle?.justifyContent || "flex-start";
        div.style.paddingLeft = el.boxStyle?.paddingLeft || "2px";
        div.style.paddingRight = el.boxStyle?.paddingRight || "2px";
        div.style.paddingTop = el.boxStyle?.paddingTop || "2px";
        div.style.paddingBottom = el.boxStyle?.paddingBottom || "2px";
        div.style.whiteSpace = "pre-wrap";
        div.style.overflow = "hidden";
        if (el.boxStyle?.background) div.style.background = el.boxStyle.background;

        renderRunsInto(div, el.runs || []);
        layer.appendChild(div);
      }

      if (el.type === "image") {
        const img = document.createElement("img");
        img.className = "slide-image";
        img.src = el.src;
        img.alt = "";
        img.style.position = "absolute";
        img.style.left = `${el.x}px`;
        img.style.top = `${el.y}px`;
        img.style.width = `${el.w}px`;
        img.style.height = `${el.h}px`;
        img.style.objectFit = "fill";
        layer.appendChild(img);
      }
    }

    canvas.appendChild(layer);
    host.appendChild(canvas);
    mount.appendChild(host);
    return host;
  }

  function renderThumbnail(slide, size = 168) {
    const canvas = document.createElement("canvas");
    const ratio = slide.height / slide.width;
    canvas.width = size;
    canvas.height = Math.round(size * ratio);

    const ctx = canvas.getContext("2d");
    ctx.fillStyle = slide.background || "#FFFFFF";
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    const sx = canvas.width / slide.width;
    const sy = canvas.height / slide.height;

    for (const el of slide.elements) {
      if (el.type === "shape") {
        ctx.fillStyle = el.fill || "#FFFFFF";
        ctx.fillRect(el.x * sx, el.y * sy, el.w * sx, el.h * sy);
      } else if (el.type === "image") {
        const img = new Image();
        img.src = el.src;
        img.onload = () => {
          ctx.drawImage(img, el.x * sx, el.y * sy, el.w * sx, el.h * sy);
        };
      } else if (el.type === "text") {
        const baseRun = (el.runs || []).find(r => r.text && r.text !== "\n") || { style: {} };
        ctx.fillStyle = baseRun.style.color || "#111111";
        ctx.font = `${Math.max(8, Math.round((baseRun.style.fontSize || 20) * sy))}px sans-serif`;
        ctx.textBaseline = "top";
        drawWrappedText(
          ctx,
          el.text,
          el.x * sx,
          el.y * sy,
          el.w * sx,
          Math.max(10, (baseRun.style.fontSize || 20) * sy * 1.2),
          baseRun.style.textAlign || "left"
        );
      }
    }

    return canvas;
  }

  function drawWrappedText(ctx, text, x, y, maxWidth, lineHeight, textAlign = "left") {
    const lines = String(text || "").split(/\n/);
    let currentY = y;
    ctx.textAlign = textAlign;

    function drawLine(line) {
      let drawX = x;
      if (textAlign === "center") drawX = x + maxWidth / 2;
      if (textAlign === "right") drawX = x + maxWidth;
      ctx.fillText(line, drawX, currentY, maxWidth);
      currentY += lineHeight;
    }

    for (const line of lines) {
      const words = line.split(/\s+/).filter(Boolean);
      let current = "";

      for (const word of words) {
        const test = current ? `${current} ${word}` : word;
        if (ctx.measureText(test).width > maxWidth && current) {
          drawLine(current);
          current = word;
        } else {
          current = test;
        }
      }

      if (current) drawLine(current);
      else currentY += lineHeight;
    }
  }

  window.PptxPhase1 = {
    parsePptx,
    renderSlide,
    renderThumbnail
  };
})();