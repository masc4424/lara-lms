// (function () {
//   const EMU_PER_PX = 9525;

//   function parseXml(xmlText) {
//     return new DOMParser().parseFromString(xmlText, "application/xml");
//   }

//   function qsa(node, selector) {
//     return Array.from(node.querySelectorAll(selector));
//   }

//   function first(node, selectors) {
//     if (!node) return null;
//     for (const sel of selectors) {
//       const found = node.querySelector(sel);
//       if (found) return found;
//     }
//     return null;
//   }

//   function directChildren(node, selectors) {
//     if (!node) return [];
//     const matcher = selectors.join(",");
//     return Array.from(node.children).filter(child => child.matches(matcher));
//   }

//   function resolvePath(baseDir, target) {
//     if (!target) return target;
//     if (/^[a-z]+:\/\//i.test(target)) return target;
//     const cleanBase = baseDir ? baseDir.split("/").filter(Boolean) : [];
//     const parts = String(target).split("/");
//     for (const part of parts) {
//       if (!part || part === ".") continue;
//       if (part === "..") cleanBase.pop();
//       else cleanBase.push(part);
//     }
//     return cleanBase.join("/");
//   }

//   function parseRelationships(xmlText, baseDir) {
//     const doc = parseXml(xmlText);
//     const rels = new Map();
//     qsa(doc, "Relationship").forEach(rel => {
//       const id = rel.getAttribute("Id");
//       const target = rel.getAttribute("Target") || "";
//       rels.set(id, {
//         target: resolvePath(baseDir, target),
//         type: rel.getAttribute("Type") || ""
//       });
//     });
//     return rels;
//   }

//   function emuToPx(value) {
//     return Math.round(Number(value || 0) / EMU_PER_PX);
//   }

//   function clamp(num, min, max) {
//     return Math.min(Math.max(num, min), max);
//   }

//   function hexToRgb(hex) {
//     if (!hex) return null;
//     const normalized = hex.replace("#", "").trim();
//     if (normalized.length !== 6) return null;
//     return {
//       r: parseInt(normalized.slice(0, 2), 16),
//       g: parseInt(normalized.slice(2, 4), 16),
//       b: parseInt(normalized.slice(4, 6), 16)
//     };
//   }

//   function rgbToHex(r, g, b) {
//     return "#" + [r, g, b].map(v => Number(v).toString(16).padStart(2, "0")).join("").toUpperCase();
//   }

//   function applyLum(hex, lumMod, lumOff) {
//     if (!hex) return hex;
//     const rgb = hexToRgb(hex);
//     if (!rgb) return hex;

//     let { r, g, b } = rgb;

//     if (lumMod != null) {
//       const mod = Number(lumMod) / 100000;
//       r = Math.round(r * mod);
//       g = Math.round(g * mod);
//       b = Math.round(b * mod);
//     }

//     if (lumOff != null) {
//       const off = 255 * (Number(lumOff) / 100000);
//       r = Math.round(r + off);
//       g = Math.round(g + off);
//       b = Math.round(b + off);
//     }

//     return rgbToHex(clamp(r, 0, 255), clamp(g, 0, 255), clamp(b, 0, 255));
//   }

//   function applyAlpha(hex, alpha) {
//     if (!hex || alpha == null) return hex;
//     const a = Math.round((Number(alpha) / 100000) * 255);
//     const rgb = hexToRgb(hex);
//     if (!rgb) return hex;
//     return `rgba(${rgb.r},${rgb.g},${rgb.b},${(a / 255).toFixed(3)})`;
//   }

//   function schemeKeyNormalize(val) {
//     const map = { bg1: "lt1", tx1: "dk1", bg2: "lt2", tx2: "dk2" };
//     return map[val] || val;
//   }

//   function parseThemeColorMap(themeDoc) {
//     const scheme = first(themeDoc, ["a\\:clrScheme", "clrScheme"]);
//     const out = {};
//     if (!scheme) return out;

//     Array.from(scheme.children).forEach(node => {
//       const key = node.localName;
//       const colorNode = first(node, ["a\\:srgbClr", "srgbClr", "a\\:sysClr", "sysClr"]);
//       if (!colorNode) return;

//       let color = null;
//       if (colorNode.localName === "srgbClr") color = colorNode.getAttribute("val");
//       else if (colorNode.localName === "sysClr") color = colorNode.getAttribute("lastClr");

//       if (color) out[key] = "#" + color.toUpperCase();
//     });

//     return out;
//   }

//   function parseThemeFontMap(themeDoc) {
//     if (!themeDoc) return {};
//     const fmtScheme = first(themeDoc, ["a\\:fontScheme", "fontScheme"]);
//     if (!fmtScheme) return {};

//     const majorFont = first(fmtScheme, ["a\\:majorFont", "majorFont"]);
//     const minorFont = first(fmtScheme, ["a\\:minorFont", "minorFont"]);
//     const getLatinFont = node => first(node, ["a\\:latin", "latin"])?.getAttribute("typeface") || null;

//     return {
//       "+mj-lt": getLatinFont(majorFont) || "Calibri",
//       "+mn-lt": getLatinFont(minorFont) || "Calibri"
//     };
//   }

//   function parseColor(node, themeColors = {}, fallback = null) {
//     if (!node) return fallback;

//     const srgb = first(node, ["a\\:srgbClr", "srgbClr"]);
//     if (srgb?.getAttribute("val")) {
//       let hex = "#" + srgb.getAttribute("val").toUpperCase();
//       const alpha = first(srgb, ["a\\:alpha", "alpha"])?.getAttribute("val");
//       if (alpha) hex = applyAlpha(hex, alpha);
//       return hex;
//     }

//     const sys = first(node, ["a\\:sysClr", "sysClr"]);
//     if (sys?.getAttribute("lastClr")) {
//       return "#" + sys.getAttribute("lastClr").toUpperCase();
//     }

//     const scheme = first(node, ["a\\:schemeClr", "schemeClr"]);
//     if (scheme?.getAttribute("val")) {
//       const key = schemeKeyNormalize(scheme.getAttribute("val"));
//       let color = themeColors[key] || fallback;
//       if (!color) return color;

//       const lumMod = first(scheme, ["a\\:lumMod", "lumMod"])?.getAttribute("val");
//       const lumOff = first(scheme, ["a\\:lumOff", "lumOff"])?.getAttribute("val");
//       const alpha = first(scheme, ["a\\:alpha", "alpha"])?.getAttribute("val");

//       color = applyLum(color, lumMod, lumOff);
//       if (alpha) color = applyAlpha(color, alpha);
//       return color;
//     }

//     const prst = first(node, ["a\\:prstClr", "prstClr"]);
//     if (prst?.getAttribute("val")) {
//       const preset = prst.getAttribute("val").toLowerCase();
//       const presetMap = {
//         black: "#000000",
//         white: "#FFFFFF",
//         red: "#FF0000",
//         blue: "#0000FF",
//         green: "#008000",
//         yellow: "#FFFF00",
//         gray: "#808080",
//         grey: "#808080",
//         orange: "#FFA500",
//         purple: "#800080",
//         cyan: "#00FFFF",
//         magenta: "#FF00FF",
//         darkblue: "#00008B",
//         darkred: "#8B0000",
//         darkgreen: "#006400",
//         lightblue: "#ADD8E6",
//         lightgray: "#D3D3D3",
//         lightgrey: "#D3D3D3"
//       };
//       return presetMap[preset] || fallback;
//     }

//     return fallback;
//   }

//   function getPlaceholderEl(node) {
//     const nvSpPr = first(node, ["p\\:nvSpPr", "nvSpPr"]);
//     if (!nvSpPr) return null;
//     const nvPr = first(nvSpPr, ["p\\:nvPr", "nvPr"]);
//     if (!nvPr) return null;
//     return first(nvPr, ["p\\:ph", "ph"]);
//   }

//   function getPlaceholderSignature(node) {
//     const ph = getPlaceholderEl(node);
//     if (!ph) return null;
//     return {
//       type: ph.getAttribute("type") || "body",
//       idx: ph.getAttribute("idx") || "0"
//     };
//   }

//   function getPlaceholderType(node) {
//     const ph = getPlaceholderEl(node);
//     return ph?.getAttribute("type") || null;
//   }

//   function samePlaceholder(a, b) {
//     if (!a || !b) return false;
//     return a.type === b.type && a.idx === b.idx;
//   }

//   function getLocalXfrm(node) {
//     const xfrm = first(node, ["a\\:xfrm", "p\\:xfrm", "xfrm"]);
//     const off = first(xfrm || node, ["a\\:off", "off"]);
//     const ext = first(xfrm || node, ["a\\:ext", "ext"]);

//     if (!off || !ext) return null;

//     const rot = xfrm?.getAttribute("rot");
//     const flipH = xfrm?.getAttribute("flipH") === "1";
//     const flipV = xfrm?.getAttribute("flipV") === "1";

//     return {
//       x: emuToPx(off.getAttribute("x")),
//       y: emuToPx(off.getAttribute("y")),
//       w: emuToPx(ext.getAttribute("cx")),
//       h: emuToPx(ext.getAttribute("cy")),
//       rot: rot ? Number(rot) / 60000 : 0,
//       flipH,
//       flipV
//     };
//   }

//   function isTinyBox(xfrm) {
//     if (!xfrm) return true;
//     return xfrm.w < 300 || xfrm.h < 80;
//   }

//   function getResolvedXfrm(node, inheritedChain = []) {
//     const own = getLocalXfrm(node);
//     const phType = getPlaceholderType(node);

//     if (phType && ["title", "ctrTitle", "subTitle", "body"].includes(phType)) {
//       for (const refNode of inheritedChain) {
//         const inherited = getLocalXfrm(refNode);
//         if (inherited && (isTinyBox(own) || !own)) {
//           return inherited;
//         }
//       }
//     }

//     if (own) return own;

//     for (const refNode of inheritedChain) {
//       const inherited = getLocalXfrm(refNode);
//       if (inherited) return inherited;
//     }

//     return null;
//   }

//   function parseSolidFillColor(node, themeColors = {}, fallback = null) {
//     const solidFill = first(node, ["a\\:solidFill", "solidFill"]);
//     if (!solidFill) return fallback;
//     return parseColor(solidFill, themeColors, fallback);
//   }

//   function parseGradientFillColor(node, themeColors = {}, fallback = null) {
//     const gradFill = first(node, ["a\\:gradFill", "gradFill"]);
//     if (!gradFill) return null;

//     const stops = Array.from(gradFill.querySelectorAll ? gradFill.querySelectorAll("a\\:gs, gs") : []);
//     if (!stops.length) return fallback;

//     const lin = first(gradFill, ["a\\:lin", "lin"]);
//     const ang = lin ? Number(lin.getAttribute("ang") || 0) / 60000 : 0;
//     const cssAngle = Math.round(ang) + "deg";

//     const stopColors = stops.map(stop => {
//       const pos = Math.round(Number(stop.getAttribute("pos") || 0) / 1000);
//       const color = parseColor(stop, themeColors, "#FFFFFF");
//       return `${color} ${pos}%`;
//     });

//     if (stopColors.length === 1) return stopColors[0].split(" ")[0];
//     return `linear-gradient(${cssAngle}, ${stopColors.join(", ")})`;
//   }

//   function getShapeFillFromNode(spPrNode, themeColors, inheritedFill = null) {
//     if (!spPrNode) return inheritedFill;

//     const noFill = first(spPrNode, ["a\\:noFill", "noFill"]);
//     if (noFill) return null;

//     const solidColor = parseSolidFillColor(spPrNode, themeColors, null);
//     if (solidColor) return solidColor;

//     const gradColor = parseGradientFillColor(spPrNode, themeColors, null);
//     if (gradColor) return gradColor;

//     const blipFill = first(spPrNode, ["a\\:blipFill", "blipFill"]);
//     if (blipFill) return "__IMAGE_FILL__";

//     return inheritedFill;
//   }

//   function getResolvedShapeFill(node, themeColors, inheritedChain = []) {
//     const ownSpPr = first(node, ["p\\:spPr", "spPr", "a\\:tcPr", "tcPr"]);
//     const own = getShapeFillFromNode(ownSpPr, themeColors, null);
//     if (own !== null) return own;

//     const styleNode = first(node, ["p\\:style", "style"]);
//     if (styleNode) {
//       const fillRef = first(styleNode, ["a\\:fillRef", "fillRef"]);
//       if (fillRef) {
//         const color = parseColor(fillRef, themeColors, null);
//         if (color) return color;
//       }
//     }

//     for (const refNode of inheritedChain) {
//       const refSpPr = first(refNode, ["p\\:spPr", "spPr", "a\\:tcPr", "tcPr"]);
//       const inherited = getShapeFillFromNode(refSpPr, themeColors, null);
//       if (inherited !== null) return inherited;
//     }

//     return null;
//   }

//   function parseParagraphAlign(pPr) {
//     if (!pPr) return null;
//     const algn = pPr.getAttribute("algn");
//     if (algn === "ctr") return "center";
//     if (algn === "r") return "right";
//     if (algn === "just") return "justify";
//     if (algn === "l") return "left";
//     return null;
//   }

//   function getInheritedParagraphDefaultRPr(shapeNode, inheritedChain = []) {
//     let lstStyle = first(shapeNode, ["a\\:lstStyle", "lstStyle"]);
//     let lvl1 = first(lstStyle, ["a\\:lvl1pPr", "lvl1pPr"]);
//     let defRPr = first(lvl1, ["a\\:defRPr", "defRPr"]);
//     if (defRPr) return defRPr;

//     for (const refNode of inheritedChain) {
//       lstStyle = first(refNode, ["a\\:lstStyle", "lstStyle"]);
//       lvl1 = first(lstStyle, ["a\\:lvl1pPr", "lvl1pPr"]);
//       defRPr = first(lvl1, ["a\\:defRPr", "defRPr"]);
//       if (defRPr) return defRPr;
//     }

//     return null;
//   }

//   function parseRunStyle(runNode, shapeNode, themeColors, themeFonts = {}, inherited = {}, inheritedChain = []) {
//     const style = Object.assign({}, inherited);

//     let sourceRPr = first(runNode, ["a\\:rPr", "rPr"]);

//     if (!sourceRPr) {
//       sourceRPr =
//         first(shapeNode, [
//           "a\\:lstStyle a\\:defPPr a\\:defRPr",
//           "lstStyle defPPr defRPr",
//           "a\\:defRPr",
//           "defRPr"
//         ]) || null;
//     }

//     if (!sourceRPr) {
//       sourceRPr = getInheritedParagraphDefaultRPr(shapeNode, inheritedChain);
//     }

//     if (!sourceRPr) {
//       for (const refNode of inheritedChain) {
//         sourceRPr =
//           first(refNode, [
//             "a\\:lstStyle a\\:defPPr a\\:defRPr",
//             "lstStyle defPPr defRPr",
//             "a\\:defRPr",
//             "defRPr"
//           ]) || null;

//         if (!sourceRPr) {
//           sourceRPr = getInheritedParagraphDefaultRPr(refNode, []);
//         }

//         if (sourceRPr) break;
//       }
//     }

//     if (sourceRPr) {
//       const sz = sourceRPr.getAttribute("sz");
//       if (sz) style.fontSize = Math.max(8, Math.round(Number(sz) / 100));

//       if (sourceRPr.getAttribute("b") === "1") style.fontWeight = "700";
//       else if (sourceRPr.getAttribute("b") === "0") style.fontWeight = "400";

//       if (sourceRPr.getAttribute("i") === "1") style.fontStyle = "italic";

//       const u = sourceRPr.getAttribute("u");
//       if (u && u !== "none") style.textDecoration = "underline";
//       else if (u === "none") style.textDecoration = "none";

//       const latin = first(sourceRPr, ["a\\:latin", "latin"]);
//       if (latin?.getAttribute("typeface")) {
//         let tf = latin.getAttribute("typeface");
//         tf = themeFonts[tf] || tf;
//         style.fontFamily = tf;
//       }

//       const color =
//         parseColor(sourceRPr, themeColors, null) ||
//         parseSolidFillColor(sourceRPr, themeColors, null);

//       if (color) style.color = color;
//     }

//     return style;
//   }

//   function getResolvedTxBody(node, inheritedChain = []) {
//     const own = first(node, ["p\\:txBody", "txBody"]);
//     if (own) return own;
//     for (const refNode of inheritedChain) {
//       const tx = first(refNode, ["p\\:txBody", "txBody"]);
//       if (tx) return tx;
//     }
//     return null;
//   }

//   function parseTextRuns(txBody, shapeNode, themeColors, themeFonts = {}, inheritedChain = []) {
//     if (!txBody) return [];

//     const paragraphs = directChildren(txBody, ["a\\:p", "p"]);
//     const runs = [];

//     for (const p of paragraphs) {
//       const pPr = first(p, ["a\\:pPr", "pPr"]);
//       const paraAlign = parseParagraphAlign(pPr) || "left";

//       let pDefRPr = first(pPr, ["a\\:defRPr", "defRPr"]);
//       if (!pDefRPr) {
//         for (const refNode of inheritedChain) {
//           const refTx = first(refNode, ["p\\:txBody", "txBody"]);
//           if (!refTx) continue;
//           const refP = first(refTx, ["a\\:p", "p"]);
//           const refPPr = first(refP, ["a\\:pPr", "pPr"]);
//           pDefRPr = first(refPPr, ["a\\:defRPr", "defRPr"]);
//           if (pDefRPr) break;
//         }
//       }

//       const paraInherited = { textAlign: paraAlign };

//       if (pDefRPr) {
//         const sz = pDefRPr.getAttribute("sz");
//         if (sz) paraInherited.fontSize = Math.max(8, Math.round(Number(sz) / 100));
//         const b = pDefRPr.getAttribute("b");
//         if (b === "1") paraInherited.fontWeight = "700";
//         const color = parseColor(pDefRPr, themeColors, null);
//         if (color) paraInherited.color = color;
//       }

//       const children = Array.from(p.children);
//       let hadRun = false;

//       for (const child of children) {
//         const ln = child.localName;

//         if (ln === "r") {
//           const t = first(child, ["a\\:t", "t"]);
//           if (!t) continue;
//           hadRun = true;
//           runs.push({
//             text: t.textContent || "",
//             style: parseRunStyle(child, shapeNode, themeColors, themeFonts, paraInherited, inheritedChain)
//           });
//         } else if (ln === "br") {
//           hadRun = true;
//           runs.push({ text: "\n", style: { textAlign: paraAlign } });
//         } else if (ln === "fld") {
//           const t = first(child, ["a\\:t", "t"]);
//           if (!t) continue;
//           hadRun = true;
//           runs.push({
//             text: t.textContent || "",
//             style: parseRunStyle(child, shapeNode, themeColors, themeFonts, paraInherited, inheritedChain)
//           });
//         }
//       }

//       if (!hadRun) {
//         runs.push({ text: "", style: { textAlign: paraAlign } });
//       }

//       runs.push({ text: "\n", style: { textAlign: paraAlign } });
//     }

//     if (runs.length && runs[runs.length - 1].text === "\n") runs.pop();
//     return runs;
//   }

//   function textContentFromRuns(runs) {
//     return runs.map(r => r.text).join("").trim();
//   }

//   function getResolvedBodyPr(node, inheritedChain = []) {
//     const txBody = first(node, ["p\\:txBody", "txBody"]);
//     const bodyPr = first(txBody, ["a\\:bodyPr", "bodyPr"]);
//     if (bodyPr) return bodyPr;

//     for (const refNode of inheritedChain) {
//       const refTx = first(refNode, ["p\\:txBody", "txBody"]);
//       const refBodyPr = first(refTx, ["a\\:bodyPr", "bodyPr"]);
//       if (refBodyPr) return refBodyPr;
//     }
//     return null;
//   }

//   function getShapeTextBoxStyle(node, themeColors, inheritedChain = []) {
//     const bodyPr = getResolvedBodyPr(node, inheritedChain);
//     const style = {};

//     if (bodyPr) {
//       const anchor = bodyPr.getAttribute("anchor");
//       if (anchor === "ctr") style.justifyContent = "center";
//       else if (anchor === "b") style.justifyContent = "flex-end";
//       else style.justifyContent = "flex-start";

//       const lIns = bodyPr.getAttribute("lIns");
//       const rIns = bodyPr.getAttribute("rIns");
//       const tIns = bodyPr.getAttribute("tIns");
//       const bIns = bodyPr.getAttribute("bIns");

//       style.paddingLeft = lIns ? `${emuToPx(lIns)}px` : "9px";
//       style.paddingRight = rIns ? `${emuToPx(rIns)}px` : "9px";
//       style.paddingTop = tIns ? `${emuToPx(tIns)}px` : "5px";
//       style.paddingBottom = bIns ? `${emuToPx(bIns)}px` : "5px";

//       const wrap = bodyPr.getAttribute("wrap");
//       style.wordWrap = wrap === "none" ? "nowrap" : "break-word";
//       style.whiteSpace = "pre-wrap";
//     }

//     const fill = getResolvedShapeFill(node, themeColors, inheritedChain);
//     if (fill && fill !== "__IMAGE_FILL__") style.background = fill;

//     return style;
//   }

//   async function parseBackgroundFromNode(node, themeColors, zip, relMap) {
//     if (!node) return null;

//     const bg = first(node, ["p\\:bg", "bg"]);
//     if (!bg) return null;

//     const bgPr = first(bg, ["p\\:bgPr", "bgPr"]);
//     const bgRef = first(bg, ["p\\:bgRef", "bgRef"]);

//     if (bgPr) {
//       const noFill = first(bgPr, ["a\\:noFill", "noFill"]);
//       if (noFill) return null;

//       const solidColor = parseSolidFillColor(bgPr, themeColors, null);
//       if (solidColor) return { type: "color", value: solidColor };

//       const gradColor = parseGradientFillColor(bgPr, themeColors, null);
//       if (gradColor) return { type: "gradient", value: gradColor };

//       const blipFill = first(bgPr, ["a\\:blipFill", "blipFill"]);
//       if (blipFill && zip && relMap) {
//         const blip = first(blipFill, ["a\\:blip", "blip"]);
//         const relId = blip?.getAttribute("r:embed") || blip?.getAttribute("embed");
//         const imgPath = relId ? relMap.get(relId)?.target : null;
//         if (imgPath && zip.has(imgPath)) {
//           const url = await zip.getBlobUrl(imgPath);
//           const stretch = first(blipFill, ["a\\:stretch", "stretch"]);
//           return { type: "image", value: url, stretch: !!stretch };
//         }
//       }
//     }

//     if (bgRef) {
//       const color = parseColor(bgRef, themeColors, null);
//       if (color) return { type: "color", value: color };
//     }

//     return null;
//   }

//   async function loadTheme(zip) {
//     const themePath = "ppt/theme/theme1.xml";
//     if (!zip.has(themePath)) return { doc: null, colors: {}, fonts: {} };
//     const doc = parseXml(await zip.getText(themePath));
//     return {
//       doc,
//       colors: parseThemeColorMap(doc),
//       fonts: parseThemeFontMap(doc)
//     };
//   }

//   function isMasterTemplateOnlyShape(node) {
//     const ph = getPlaceholderEl(node);
//     if (!ph) return false;

//     const spPr = first(node, ["p\\:spPr", "spPr"]);
//     if (spPr) {
//       const noFill = first(spPr, ["a\\:noFill", "noFill"]);
//       if (!noFill) {
//         const solidFill = first(spPr, ["a\\:solidFill", "solidFill"]);
//         const gradFill = first(spPr, ["a\\:gradFill", "gradFill"]);
//         const blipFill = first(spPr, ["a\\:blipFill", "blipFill"]);
//         if (solidFill || gradFill || blipFill) return false;
//       }
//     }

//     return true;
//   }

//   function shapeHasRealText(node) {
//     const txBody = first(node, ["p\\:txBody", "txBody"]);
//     if (!txBody) return false;
//     const runs = Array.from(txBody.querySelectorAll ? txBody.querySelectorAll("a\\:r, r") : []);
//     return runs.some(r => {
//       const t = first(r, ["a\\:t", "t"]);
//       return t && t.textContent.trim().length > 0;
//     });
//   }

//   function getBlipFillImageRel(node) {
//     const blipFill = first(node, ["a\\:blipFill", "blipFill"]);
//     if (!blipFill) return null;
//     const blip = first(blipFill, ["a\\:blip", "blip"]);
//     return blip?.getAttribute("r:embed") || blip?.getAttribute("embed") || null;
//   }

//   function getShapeBorder(spPr, themeColors) {
//     const ln = first(spPr, ["a\\:ln", "ln"]);
//     if (!ln) return null;

//     const noFillLn = first(ln, ["a\\:noFill", "noFill"]);
//     if (noFillLn) return null;

//     const lnColor = parseSolidFillColor(ln, themeColors, null) || "#000000";
//     const w = ln.getAttribute("w");
//     const lnPx = w ? Math.max(1, Math.round(Number(w) / EMU_PER_PX)) : 1;

//     return `${lnPx}px solid ${lnColor}`;
//   }

//   function buildInheritanceChain(node, placeholderRefs = []) {
//     const chain = [];
//     for (const ref of placeholderRefs) {
//       if (ref && ref !== node) chain.push(ref);
//     }
//     return chain;
//   }

//   async function processShapeNode(node, local, rels, theme, zip, options = {}) {
//     const {
//       offsetX = 0,
//       offsetY = 0,
//       skipPlaceholders = false,
//       zIndex = 1,
//       placeholderRefs = []
//     } = options;

//     const elements = [];
//     const inheritedChain = buildInheritanceChain(node, placeholderRefs);

//     if (local === "sp") {
//       if (skipPlaceholders && isMasterTemplateOnlyShape(node)) return elements;

//       const xfrm = getResolvedXfrm(node, inheritedChain);
//       if (!xfrm) return elements;

//       const x = xfrm.x + offsetX;
//       const y = xfrm.y + offsetY;

//       const txBody = getResolvedTxBody(node, inheritedChain);
//       const fill = getResolvedShapeFill(node, theme.colors, inheritedChain);

//       const spPr = first(node, ["p\\:spPr", "spPr"]) || first(inheritedChain[0], ["p\\:spPr", "spPr"]);
//       const prstGeom = first(spPr, ["a\\:prstGeom", "prstGeom"]);
//       const geomPreset = prstGeom?.getAttribute("prst") || "rect";

//       let borderRadius = "0";
//       if (geomPreset === "roundRect") borderRadius = "8px";
//       else if (geomPreset === "ellipse") borderRadius = "50%";

//       const border = spPr ? getShapeBorder(spPr, theme.colors) : null;

//       if (fill && fill !== "__IMAGE_FILL__") {
//         elements.push({
//           type: "shape",
//           shapeType: geomPreset,
//           x,
//           y,
//           w: xfrm.w,
//           h: xfrm.h,
//           fill,
//           borderRadius,
//           border,
//           rot: xfrm.rot,
//           flipH: xfrm.flipH,
//           flipV: xfrm.flipV,
//           zIndex
//         });
//       }

//       if (fill === "__IMAGE_FILL__") {
//         const relId = getBlipFillImageRel(spPr);
//         const imagePath = relId ? rels.get(relId)?.target : null;
//         if (imagePath && zip.has(imagePath)) {
//           const src = await zip.getBlobUrl(imagePath);
//           elements.push({
//             type: "imageFillShape",
//             x,
//             y,
//             w: xfrm.w,
//             h: xfrm.h,
//             src,
//             borderRadius,
//             border,
//             rot: xfrm.rot,
//             flipH: xfrm.flipH,
//             flipV: xfrm.flipV,
//             zIndex
//           });
//         }
//       }

//       if (txBody) {
//         const isPhShape = !!getPlaceholderEl(node);
//         const hasReal = shapeHasRealText(node);
//         const inheritedHasText = inheritedChain.some(shapeHasRealText);
//         const shouldRenderText = !skipPlaceholders || !isPhShape || hasReal || inheritedHasText;

//         if (shouldRenderText) {
//           const runs = parseTextRuns(txBody, node, theme.colors, theme.fonts, inheritedChain);
//           const text = textContentFromRuns(runs);

//           if (text || runs.length) {
//             const textBoxStyle = getShapeTextBoxStyle(node, theme.colors, inheritedChain);
//             elements.push({
//               type: "text",
//               x,
//               y,
//               w: xfrm.w,
//               h: xfrm.h,
//               text,
//               runs,
//               boxStyle: textBoxStyle,
//               rot: xfrm.rot,
//               flipH: xfrm.flipH,
//               flipV: xfrm.flipV,
//               zIndex: zIndex + 1
//             });
//           }
//         }
//       }
//     }

//     if (local === "pic") {
//       const xfrm = getResolvedXfrm(node, inheritedChain);
//       const blip = first(node, ["a\\:blip", "blip"]);
//       const relId = blip?.getAttribute("r:embed") || blip?.getAttribute("embed");
//       const imagePath = relId ? rels.get(relId)?.target : null;

//       if (!xfrm || !imagePath) return elements;

//       let src = null;
//       try {
//         src = await zip.getBlobUrl(imagePath);
//       } catch (e) {
//         console.warn("Could not load image:", imagePath, e);
//         return elements;
//       }

//       const srcRect = first(node, ["a\\:srcRect", "srcRect"]);
//       let crop = null;
//       if (srcRect) {
//         crop = {
//           l: Number(srcRect.getAttribute("l") || 0) / 100000,
//           r: Number(srcRect.getAttribute("r") || 0) / 100000,
//           t: Number(srcRect.getAttribute("t") || 0) / 100000,
//           b: Number(srcRect.getAttribute("b") || 0) / 100000
//         };
//       }

//       elements.push({
//         type: "image",
//         x: xfrm.x + offsetX,
//         y: xfrm.y + offsetY,
//         w: xfrm.w,
//         h: xfrm.h,
//         src,
//         crop,
//         rot: xfrm.rot,
//         flipH: xfrm.flipH,
//         flipV: xfrm.flipV,
//         zIndex
//       });
//     }

//     if (local === "grpSp") {
//       const grpXfrm = getResolvedXfrm(node, inheritedChain) || { x: 0, y: 0 };

//       let childIndex = 0;
//       for (const child of Array.from(node.children)) {
//         const cl = child.localName;
//         if (["sp", "pic", "grpSp", "graphicFrame", "cxnSp"].includes(cl)) {
//           const childEls = await processShapeNode(child, cl, rels, theme, zip, {
//             offsetX: offsetX + (grpXfrm.x || 0),
//             offsetY: offsetY + (grpXfrm.y || 0),
//             skipPlaceholders,
//             zIndex: zIndex + childIndex,
//             placeholderRefs
//           });
//           elements.push(...childEls);
//           childIndex += 5;
//         }
//       }
//     }

//     if (local === "graphicFrame") {
//       const xfrm = getResolvedXfrm(node, inheritedChain);
//       if (!xfrm) return elements;

//       const tbl = first(node, ["a\\:tbl", "tbl"]);
//       if (tbl) {
//         const tableEl = await parseTable(tbl, node, theme, xfrm, offsetX, offsetY, zIndex);
//         if (tableEl) elements.push(tableEl);
//       }
//     }

//     if (local === "cxnSp") {
//       const xfrm = getResolvedXfrm(node, inheritedChain);
//       if (!xfrm) return elements;

//       const spPr = first(node, ["p\\:spPr", "spPr"]);
//       const ln = first(spPr, ["a\\:ln", "ln"]);
//       let lineColor = "#000000";
//       let lineWidth = 1;

//       if (ln) {
//         const lnColor = parseSolidFillColor(ln, theme.colors, null);
//         if (lnColor) lineColor = lnColor;
//         const w = ln.getAttribute("w");
//         if (w) lineWidth = Math.max(1, Math.round(Number(w) / EMU_PER_PX));
//       }

//       elements.push({
//         type: "line",
//         x: xfrm.x + offsetX,
//         y: xfrm.y + offsetY,
//         w: xfrm.w,
//         h: xfrm.h,
//         color: lineColor,
//         lineWidth,
//         rot: xfrm.rot,
//         flipH: xfrm.flipH,
//         flipV: xfrm.flipV,
//         zIndex
//       });
//     }

//     return elements;
//   }

//   async function parseTable(tbl, frameNode, theme, xfrm, offsetX, offsetY, zIndex) {
//     const rows = Array.from(tbl.querySelectorAll ? tbl.querySelectorAll("a\\:tr, tr") : []);
//     if (!rows.length) return null;

//     const tableData = rows.map(tr => {
//       const cells = Array.from(tr.querySelectorAll ? tr.querySelectorAll("a\\:tc, tc") : []);
//       return cells.map(tc => {
//         const txBody = first(tc, ["a\\:txBody", "txBody"]);
//         const runs = txBody ? parseTextRuns(txBody, tc, theme.colors, theme.fonts) : [];
//         const text = textContentFromRuns(runs);
//         const fill = getResolvedShapeFill(tc, theme.colors, []);
//         const tcPr = first(tc, ["a\\:tcPr", "tcPr"]);
//         const colspan = Number(tcPr?.getAttribute("gridSpan") || 1);
//         const rowspan = Number(tcPr?.getAttribute("rowSpan") || 1);
//         return { text, runs, fill, colspan, rowspan };
//       });
//     });

//     return {
//       type: "table",
//       x: xfrm.x + offsetX,
//       y: xfrm.y + offsetY,
//       w: xfrm.w,
//       h: xfrm.h,
//       rows: tableData,
//       zIndex
//     };
//   }

//   function applyTransform(el, xfrm) {
//     if (!xfrm) return;
//     const transforms = [];
//     if (xfrm.rot) transforms.push(`rotate(${xfrm.rot}deg)`);
//     if (xfrm.flipH) transforms.push(`scaleX(-1)`);
//     if (xfrm.flipV) transforms.push(`scaleY(-1)`);
//     if (transforms.length) {
//       el.style.transform = transforms.join(" ");
//       el.style.transformOrigin = "center center";
//     }
//   }

//   function renderRunsInto(container, runs) {
//     let line = document.createElement("div");
//     line.style.display = "block";
//     line.style.width = "100%";
//     line.style.lineHeight = "1.05";
//     container.appendChild(line);

//     for (const run of runs) {
//       if (run.text === "\n") {
//         line = document.createElement("div");
//         line.style.display = "block";
//         line.style.width = "100%";
//         line.style.lineHeight = "1.05";
//         container.appendChild(line);
//         continue;
//       }

//       const span = document.createElement("span");
//       span.textContent = run.text;

//       if (run.style.fontSize) span.style.fontSize = `${run.style.fontSize}px`;
//       if (run.style.fontWeight) span.style.fontWeight = run.style.fontWeight;
//       if (run.style.fontStyle) span.style.fontStyle = run.style.fontStyle;
//       if (run.style.textDecoration) span.style.textDecoration = run.style.textDecoration;
//       if (run.style.fontFamily) span.style.fontFamily = `"${run.style.fontFamily}", Arial, sans-serif`;
//       else span.style.fontFamily = "Arial, sans-serif";
//       if (run.style.color) span.style.color = run.style.color;

//       line.style.textAlign = run.style.textAlign || "left";
//       line.appendChild(span);
//     }
//   }

//   function applyCropToImage(img, el) {
//     if (!el.crop) {
//       img.style.width = "100%";
//       img.style.height = "100%";
//       img.style.objectFit = "cover";
//       img.style.objectPosition = "center center";
//       return;
//     }

//     const { l, r, t, b } = el.crop;
//     const safeWidthFactor = Math.max(0.0001, 1 - l - r);
//     const safeHeightFactor = Math.max(0.0001, 1 - t - b);

//     img.style.position = "absolute";
//     img.style.width = `${el.w / safeWidthFactor}px`;
//     img.style.height = `${el.h / safeHeightFactor}px`;
//     img.style.left = `${-(el.w * l) / safeWidthFactor}px`;
//     img.style.top = `${-(el.h * t) / safeHeightFactor}px`;
//     img.style.objectFit = "fill";
//   }

//   async function parsePptx(arrayBuffer) {
//     const zip = await new SimpleZipReader(arrayBuffer).load();
//     const theme = await loadTheme(zip);

//     const presentationXml = await zip.getText("ppt/presentation.xml");
//     const presentationDoc = parseXml(presentationXml);

//     const presRelsXml = await zip.getText("ppt/_rels/presentation.xml.rels");
//     const presRels = parseRelationships(presRelsXml, "ppt");

//     const sldSz = first(presentationDoc, ["p\\:sldSz", "sldSz"]);
//     const slideWidth = emuToPx(sldSz?.getAttribute("cx") || 12192000);
//     const slideHeight = emuToPx(sldSz?.getAttribute("cy") || 6858000);

//     const slideIdNodes = qsa(presentationDoc, "p\\:sldId, sldId");
//     const slidePaths = slideIdNodes
//       .map(node => node.getAttribute("r:id"))
//       .map(rid => presRels.get(rid)?.target)
//       .filter(Boolean);

//     const slides = [];

//     for (let index = 0; index < slidePaths.length; index++) {
//       const slidePath = slidePaths[index];
//       const slideXml = await zip.getText(slidePath);
//       const slideDoc = parseXml(slideXml);

//       const relsPath = slidePath.replace("ppt/slides/", "ppt/slides/_rels/") + ".rels";
//       const slideRels = zip.has(relsPath)
//         ? parseRelationships(await zip.getText(relsPath), "ppt/slides")
//         : new Map();

//       let layoutDoc = null;
//       let layoutRels = new Map();
//       let masterDoc = null;
//       let masterRels = new Map();

//       const slideLayoutRel = Array.from(slideRels.values()).find(r => /slideLayout/i.test(r.type));

//       if (slideLayoutRel?.target && zip.has(slideLayoutRel.target)) {
//         layoutDoc = parseXml(await zip.getText(slideLayoutRel.target));

//         const layoutRelsPath =
//           slideLayoutRel.target.replace("ppt/slideLayouts/", "ppt/slideLayouts/_rels/") + ".rels";

//         if (zip.has(layoutRelsPath)) {
//           layoutRels = parseRelationships(await zip.getText(layoutRelsPath), "ppt/slideLayouts");
//         }

//         const masterRel = Array.from(layoutRels.values()).find(r => /slideMaster/i.test(r.type));

//         if (masterRel?.target && zip.has(masterRel.target)) {
//           masterDoc = parseXml(await zip.getText(masterRel.target));

//           const masterRelsPath =
//             masterRel.target.replace("ppt/slideMasters/", "ppt/slideMasters/_rels/") + ".rels";

//           if (zip.has(masterRelsPath)) {
//             masterRels = parseRelationships(await zip.getText(masterRelsPath), "ppt/slideMasters");
//           }
//         }
//       }

//       const slideBg = await parseBackgroundFromNode(first(slideDoc, ["p\\:cSld", "cSld"]), theme.colors, zip, slideRels);
//       const layoutBg = await parseBackgroundFromNode(first(layoutDoc, ["p\\:cSld", "cSld"]), theme.colors, zip, layoutRels);
//       const masterBg = await parseBackgroundFromNode(first(masterDoc, ["p\\:cSld", "cSld"]), theme.colors, zip, masterRels);

//       const background = slideBg ?? layoutBg ?? masterBg;
//       const elements = [];
//       let zCounter = 1;

//       const slideSpTree = first(slideDoc, ["p\\:spTree", "spTree"]);
//       const layoutSpTree = first(layoutDoc, ["p\\:spTree", "spTree"]);
//       const masterSpTree = first(masterDoc, ["p\\:spTree", "spTree"]);

//       const masterPlaceholderMap = new Map();
//       if (masterSpTree) {
//         for (const child of Array.from(masterSpTree.children || [])) {
//           const sig = getPlaceholderSignature(child);
//           if (sig) masterPlaceholderMap.set(`${sig.type}:${sig.idx}`, child);
//         }
//       }

//       const layoutPlaceholderMap = new Map();
//       if (layoutSpTree) {
//         for (const child of Array.from(layoutSpTree.children || [])) {
//           const sig = getPlaceholderSignature(child);
//           if (sig) layoutPlaceholderMap.set(`${sig.type}:${sig.idx}`, child);
//         }
//       }

//       if (masterSpTree) {
//         for (const node of Array.from(masterSpTree.children)) {
//           const local = node.localName;
//           if (["sp", "pic", "grpSp", "graphicFrame", "cxnSp"].includes(local)) {
//             const els = await processShapeNode(node, local, masterRels, theme, zip, {
//               offsetX: 0,
//               offsetY: 0,
//               skipPlaceholders: true,
//               zIndex: zCounter,
//               placeholderRefs: []
//             });
//             elements.push(...els);
//             zCounter += 10;
//           }
//         }
//       }

//       if (layoutSpTree) {
//         for (const node of Array.from(layoutSpTree.children)) {
//           const local = node.localName;
//           if (["sp", "pic", "grpSp", "graphicFrame", "cxnSp"].includes(local)) {
//             const sig = getPlaceholderSignature(node);
//             const masterMatch = sig ? masterPlaceholderMap.get(`${sig.type}:${sig.idx}`) || null : null;

//             const els = await processShapeNode(node, local, layoutRels, theme, zip, {
//               offsetX: 0,
//               offsetY: 0,
//               skipPlaceholders: true,
//               zIndex: zCounter,
//               placeholderRefs: masterMatch ? [masterMatch] : []
//             });
//             elements.push(...els);
//             zCounter += 10;
//           }
//         }
//       }

//       const slideNodes = slideSpTree ? Array.from(slideSpTree.children) : [];

//       for (const node of slideNodes) {
//         const local = node.localName;
//         if (!["sp", "pic", "grpSp", "graphicFrame", "cxnSp"].includes(local)) continue;

//         const sig = getPlaceholderSignature(node);
//         const layoutMatch = sig ? layoutPlaceholderMap.get(`${sig.type}:${sig.idx}`) || null : null;
//         const masterMatch = sig ? masterPlaceholderMap.get(`${sig.type}:${sig.idx}`) || null : null;

//         const refs = [];
//         if (layoutMatch) refs.push(layoutMatch);
//         if (masterMatch) refs.push(masterMatch);

//         const els = await processShapeNode(node, local, slideRels, theme, zip, {
//           offsetX: 0,
//           offsetY: 0,
//           skipPlaceholders: false,
//           zIndex: zCounter,
//           placeholderRefs: refs
//         });
//         elements.push(...els);
//         zCounter += 10;
//       }

//       elements.sort((a, b) => (a.zIndex || 0) - (b.zIndex || 0));

//       const titleCandidate = elements.find(el => el.type === "text" && el.text && el.text.length < 180);

//       slides.push({
//         index,
//         path: slidePath,
//         title: titleCandidate?.text || `Slide ${index + 1}`,
//         width: slideWidth,
//         height: slideHeight,
//         background,
//         elements
//       });
//     }

//     return { slideWidth, slideHeight, slides, themeColors: theme.colors, zip };
//   }

//   function renderSlide(slide, mount, options = {}) {
//     const scale = options.scale || 1;
//     mount.innerHTML = "";

//     const host = document.createElement("div");
//     host.className = "slide-host";
//     host.style.width = `${slide.width}px`;
//     host.style.height = `${slide.height}px`;
//     host.style.transform = `scale(${scale})`;
//     host.style.transformOrigin = "top center";
//     host.style.position = "relative";

//     const canvas = document.createElement("div");
//     canvas.className = "slide-canvas";
//     canvas.style.position = "relative";
//     canvas.style.width = `${slide.width}px`;
//     canvas.style.height = `${slide.height}px`;
//     canvas.style.overflow = "hidden";
//     canvas.style.backgroundColor = "#FFFFFF";

//     const bg = slide.background;
//     if (!bg || bg.type === "color") {
//       canvas.style.background = bg ? bg.value : "#FFFFFF";
//     } else if (bg.type === "gradient") {
//       canvas.style.background = bg.value;
//     } else if (bg.type === "image") {
//       canvas.style.backgroundImage = `url('${bg.value}')`;
//       canvas.style.backgroundSize = bg.stretch ? "100% 100%" : "cover";
//       canvas.style.backgroundPosition = "center center";
//       canvas.style.backgroundRepeat = "no-repeat";
//     }

//     const layer = document.createElement("div");
//     layer.className = "slide-layer";
//     layer.style.position = "relative";
//     layer.style.width = "100%";
//     layer.style.height = "100%";

//     for (const el of slide.elements) {
//       if (el.type === "shape") {
//         const div = document.createElement("div");
//         div.className = "slide-shape";
//         div.style.position = "absolute";
//         div.style.left = `${el.x}px`;
//         div.style.top = `${el.y}px`;
//         div.style.width = `${el.w}px`;
//         div.style.height = `${el.h}px`;
//         div.style.borderRadius = el.borderRadius || "0";
//         div.style.zIndex = String(el.zIndex || 1);
//         if (el.border) div.style.border = el.border;
//         if (el.fill && String(el.fill).startsWith("linear-gradient")) div.style.background = el.fill;
//         else div.style.background = el.fill || "transparent";
//         applyTransform(div, el);
//         layer.appendChild(div);
//       }

//       if (el.type === "imageFillShape") {
//         const wrap = document.createElement("div");
//         wrap.className = "slide-image-fill-shape";
//         wrap.style.position = "absolute";
//         wrap.style.left = `${el.x}px`;
//         wrap.style.top = `${el.y}px`;
//         wrap.style.width = `${el.w}px`;
//         wrap.style.height = `${el.h}px`;
//         wrap.style.overflow = "hidden";
//         wrap.style.borderRadius = el.borderRadius || "0";
//         wrap.style.zIndex = String(el.zIndex || 1);
//         if (el.border) wrap.style.border = el.border;

//         const img = document.createElement("img");
//         img.src = el.src;
//         img.alt = "";
//         img.style.width = "100%";
//         img.style.height = "100%";
//         img.style.objectFit = "cover";
//         img.style.display = "block";

//         wrap.appendChild(img);
//         applyTransform(wrap, el);
//         layer.appendChild(wrap);
//       }

//       if (el.type === "text") {
//         const div = document.createElement("div");
//         div.className = "slide-text";
//         div.style.position = "absolute";
//         div.style.left = `${el.x}px`;
//         div.style.top = `${el.y}px`;
//         div.style.width = `${el.w}px`;
//         div.style.height = `${el.h}px`;
//         div.style.display = "flex";
//         div.style.flexDirection = "column";
//         div.style.justifyContent = el.boxStyle?.justifyContent || "flex-start";
//         div.style.paddingLeft = el.boxStyle?.paddingLeft || "9px";
//         div.style.paddingRight = el.boxStyle?.paddingRight || "9px";
//         div.style.paddingTop = el.boxStyle?.paddingTop || "5px";
//         div.style.paddingBottom = el.boxStyle?.paddingBottom || "5px";
//         div.style.whiteSpace = "pre-wrap";
//         div.style.overflow = "visible";
//         div.style.boxSizing = "border-box";
//         div.style.lineHeight = "1.05";
//         div.style.zIndex = String(el.zIndex || 2);
//         if (el.boxStyle?.background) div.style.background = el.boxStyle.background;

//         applyTransform(div, el);
//         renderRunsInto(div, el.runs || []);
//         layer.appendChild(div);
//       }

//       if (el.type === "image") {
//         const wrap = document.createElement("div");
//         wrap.className = "slide-image-wrap";
//         wrap.style.position = "absolute";
//         wrap.style.left = `${el.x}px`;
//         wrap.style.top = `${el.y}px`;
//         wrap.style.width = `${el.w}px`;
//         wrap.style.height = `${el.h}px`;
//         wrap.style.overflow = "hidden";
//         wrap.style.zIndex = String(el.zIndex || 1);

//         const img = document.createElement("img");
//         img.className = "slide-image";
//         img.src = el.src;
//         img.alt = "";

//         applyCropToImage(img, el);

//         wrap.appendChild(img);
//         applyTransform(wrap, el);
//         layer.appendChild(wrap);
//       }

//       if (el.type === "line") {
//         const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
//         svg.style.position = "absolute";
//         svg.style.left = `${el.x}px`;
//         svg.style.top = `${el.y}px`;
//         svg.style.width = `${Math.max(1, el.w)}px`;
//         svg.style.height = `${Math.max(1, el.h)}px`;
//         svg.style.overflow = "visible";
//         svg.style.zIndex = String(el.zIndex || 1);

//         const line = document.createElementNS("http://www.w3.org/2000/svg", "line");
//         line.setAttribute("x1", el.flipH ? el.w : 0);
//         line.setAttribute("y1", el.flipV ? el.h : 0);
//         line.setAttribute("x2", el.flipH ? 0 : el.w);
//         line.setAttribute("y2", el.flipV ? 0 : el.h);
//         line.setAttribute("stroke", el.color || "#000000");
//         line.setAttribute("stroke-width", el.lineWidth || 1);
//         svg.appendChild(line);

//         applyTransform(svg, el);
//         layer.appendChild(svg);
//       }

//       if (el.type === "table") {
//         const tableWrap = document.createElement("div");
//         tableWrap.style.position = "absolute";
//         tableWrap.style.left = `${el.x}px`;
//         tableWrap.style.top = `${el.y}px`;
//         tableWrap.style.width = `${el.w}px`;
//         tableWrap.style.height = `${el.h}px`;
//         tableWrap.style.overflow = "hidden";
//         tableWrap.style.zIndex = String(el.zIndex || 1);

//         const table = document.createElement("table");
//         table.style.width = "100%";
//         table.style.height = "100%";
//         table.style.borderCollapse = "collapse";
//         table.style.tableLayout = "fixed";

//         for (const row of el.rows) {
//           const tr = document.createElement("tr");
//           for (const cell of row) {
//             const td = document.createElement("td");
//             td.style.border = "1px solid #ccc";
//             td.style.padding = "2px 4px";
//             td.style.verticalAlign = "middle";
//             td.style.overflow = "hidden";
//             td.style.fontSize = "12px";
//             td.style.lineHeight = "1.05";
//             if (cell.fill && cell.fill !== "__IMAGE_FILL__") td.style.background = cell.fill;
//             if (cell.colspan > 1) td.setAttribute("colspan", cell.colspan);
//             if (cell.rowspan > 1) td.setAttribute("rowspan", cell.rowspan);
//             renderRunsInto(td, cell.runs || []);
//             tr.appendChild(td);
//           }
//           table.appendChild(tr);
//         }

//         tableWrap.appendChild(table);
//         layer.appendChild(tableWrap);
//       }
//     }

//     canvas.appendChild(layer);
//     host.appendChild(canvas);
//     mount.appendChild(host);
//     return host;
//   }

//   function renderThumbnail(slide, size = 168) {
//     const canvas = document.createElement("canvas");
//     const ratio = slide.height / slide.width;
//     canvas.width = size;
//     canvas.height = Math.round(size * ratio);

//     const ctx = canvas.getContext("2d");
//     const bg = slide.background;

//     if (!bg || bg.type === "color") {
//       ctx.fillStyle = bg ? bg.value : "#FFFFFF";
//       ctx.fillRect(0, 0, canvas.width, canvas.height);
//     } else {
//       ctx.fillStyle = "#FFFFFF";
//       ctx.fillRect(0, 0, canvas.width, canvas.height);
//     }

//     const sx = canvas.width / slide.width;
//     const sy = canvas.height / slide.height;

//     for (const el of slide.elements) {
//       if (el.type === "shape") {
//         ctx.fillStyle = el.fill && !String(el.fill).startsWith("linear-gradient") ? el.fill : "#CCCCCC";
//         ctx.fillRect(el.x * sx, el.y * sy, el.w * sx, el.h * sy);
//       } else if (el.type === "text") {
//         const baseRun = (el.runs || []).find(r => r.text && r.text !== "\n") || { style: {} };
//         ctx.fillStyle = baseRun.style.color || "#111111";
//         ctx.font = `${Math.max(6, Math.round((baseRun.style.fontSize || 20) * sy))}px sans-serif`;
//         ctx.textBaseline = "top";
//         drawWrappedText(
//           ctx,
//           el.text,
//           el.x * sx,
//           el.y * sy,
//           el.w * sx,
//           Math.max(8, (baseRun.style.fontSize || 20) * sy * 1.05),
//           baseRun.style.textAlign || "left"
//         );
//       }
//     }

//     return canvas;
//   }

//   function drawWrappedText(ctx, text, x, y, maxWidth, lineHeight, textAlign = "left") {
//     const lines = String(text || "").split(/\n/);
//     let currentY = y;
//     ctx.textAlign = textAlign;

//     function drawLine(line) {
//       let drawX = x;
//       if (textAlign === "center") drawX = x + maxWidth / 2;
//       if (textAlign === "right") drawX = x + maxWidth;
//       ctx.fillText(line, drawX, currentY, maxWidth);
//       currentY += lineHeight;
//     }

//     for (const line of lines) {
//       const words = line.split(/\s+/).filter(Boolean);
//       let current = "";
//       for (const word of words) {
//         const test = current ? `${current} ${word}` : word;
//         if (ctx.measureText(test).width > maxWidth && current) {
//           drawLine(current);
//           current = word;
//         } else {
//           current = test;
//         }
//       }
//       if (current) drawLine(current);
//       else currentY += lineHeight;
//     }
//   }

//   window.PptxPhase1 = {
//     parsePptx,
//     renderSlide,
//     renderThumbnail
//   };
// })();


// --------------------------------------------

(function () {
  const EMU_PER_PX = 9525;

  function parseXml(xmlText) {
    return new DOMParser().parseFromString(xmlText, "application/xml");
  }
  function qsa(node, selector) { return Array.from(node.querySelectorAll(selector)); }
  function first(node, selectors) {
    if (!node) return null;
    for (const sel of selectors) { const found = node.querySelector(sel); if (found) return found; }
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
      if (part === "..") cleanBase.pop(); else cleanBase.push(part);
    }
    return cleanBase.join("/");
  }
  function parseRelationships(xmlText, baseDir) {
    const doc = parseXml(xmlText);
    const rels = new Map();
    qsa(doc, "Relationship").forEach(rel => {
      const id = rel.getAttribute("Id");
      const target = rel.getAttribute("Target") || "";
      rels.set(id, { target: resolvePath(baseDir, target), type: rel.getAttribute("Type") || "" });
    });
    return rels;
  }
  function emuToPx(value) { return Math.round(Number(value || 0) / 9525); }
  function clamp(num, min, max) { return Math.min(Math.max(num, min), max); }
  function hexToRgb(hex) {
    if (!hex) return null;
    const n = hex.replace("#", "").trim();
    if (n.length !== 6) return null;
    return { r: parseInt(n.slice(0,2),16), g: parseInt(n.slice(2,4),16), b: parseInt(n.slice(4,6),16) };
  }
  function rgbToHex(r,g,b) { return "#"+[r,g,b].map(v=>Number(v).toString(16).padStart(2,"0")).join("").toUpperCase(); }
  function applyLum(hex, lumMod, lumOff) {
    if (!hex) return hex;
    const rgb = hexToRgb(hex); if (!rgb) return hex;
    let {r,g,b} = rgb;
    if (lumMod != null) { const m=Number(lumMod)/100000; r=Math.round(r*m); g=Math.round(g*m); b=Math.round(b*m); }
    if (lumOff != null) { const o=255*(Number(lumOff)/100000); r=Math.round(r+o); g=Math.round(g+o); b=Math.round(b+o); }
    return rgbToHex(clamp(r,0,255),clamp(g,0,255),clamp(b,0,255));
  }
  function applyAlpha(hex, alpha) {
    if (!hex||alpha==null) return hex;
    const a=Math.round((Number(alpha)/100000)*255); const rgb=hexToRgb(hex); if(!rgb) return hex;
    return `rgba(${rgb.r},${rgb.g},${rgb.b},${(a/255).toFixed(3)})`;
  }
  function schemeKeyNormalize(val) {
    const map={bg1:"lt1",tx1:"dk1",bg2:"lt2",tx2:"dk2"}; return map[val]||val;
  }
  function parseThemeColorMap(themeDoc) {
    const scheme=first(themeDoc,["a\\:clrScheme","clrScheme"]); const out={};
    if (!scheme) return out;
    Array.from(scheme.children).forEach(node=>{
      const key=node.localName;
      const cn=first(node,["a\\:srgbClr","srgbClr","a\\:sysClr","sysClr"]); if(!cn) return;
      let color=null;
      if(cn.localName==="srgbClr") color=cn.getAttribute("val");
      else if(cn.localName==="sysClr") color=cn.getAttribute("lastClr");
      if(color) out[key]="#"+color.toUpperCase();
    });
    return out;
  }
  function parseThemeFontMap(themeDoc) {
    if(!themeDoc) return {};
    const fs=first(themeDoc,["a\\:fontScheme","fontScheme"]); if(!fs) return {};
    const mj=first(fs,["a\\:majorFont","majorFont"]); const mn=first(fs,["a\\:minorFont","minorFont"]);
    const getL=node=>first(node,["a\\:latin","latin"])?.getAttribute("typeface")||null;
    return {"+mj-lt":getL(mj)||"Calibri","+mn-lt":getL(mn)||"Calibri"};
  }
  function parseColor(node, themeColors={}, fallback=null) {
    if(!node) return fallback;
    const srgb=first(node,["a\\:srgbClr","srgbClr"]);
    if(srgb?.getAttribute("val")) {
      let hex="#"+srgb.getAttribute("val").toUpperCase();
      const alpha=first(srgb,["a\\:alpha","alpha"])?.getAttribute("val");
      if(alpha) hex=applyAlpha(hex,alpha); return hex;
    }
    const sys=first(node,["a\\:sysClr","sysClr"]);
    if(sys?.getAttribute("lastClr")) return "#"+sys.getAttribute("lastClr").toUpperCase();
    const scheme=first(node,["a\\:schemeClr","schemeClr"]);
    if(scheme?.getAttribute("val")) {
      const key=schemeKeyNormalize(scheme.getAttribute("val"));
      let color=themeColors[key]||fallback; if(!color) return fallback;
      const lumMod=first(scheme,["a\\:lumMod","lumMod"])?.getAttribute("val");
      const lumOff=first(scheme,["a\\:lumOff","lumOff"])?.getAttribute("val");
      const alpha=first(scheme,["a\\:alpha","alpha"])?.getAttribute("val");
      color=applyLum(color,lumMod,lumOff); if(alpha) color=applyAlpha(color,alpha); return color;
    }
    const prst=first(node,["a\\:prstClr","prstClr"]);
    if(prst?.getAttribute("val")) {
      const p=prst.getAttribute("val").toLowerCase();
      const pm={black:"#000000",white:"#FFFFFF",red:"#FF0000",blue:"#0000FF",green:"#008000",
        yellow:"#FFFF00",gray:"#808080",grey:"#808080",orange:"#FFA500",purple:"#800080",
        cyan:"#00FFFF",magenta:"#FF00FF",darkblue:"#00008B",darkred:"#8B0000",darkgreen:"#006400",
        lightblue:"#ADD8E6",lightgray:"#D3D3D3",lightgrey:"#D3D3D3"};
      return pm[p]||fallback;
    }
    return fallback;
  }
  function getPlaceholderEl(node) {
    const nvSpPr=first(node,["p\\:nvSpPr","nvSpPr"]); if(!nvSpPr) return null;
    const nvPr=first(nvSpPr,["p\\:nvPr","nvPr"]); if(!nvPr) return null;
    return first(nvPr,["p\\:ph","ph"]);
  }
  function getPlaceholderSignature(node) {
    const ph=getPlaceholderEl(node); if(!ph) return null;
    return {type:ph.getAttribute("type")||"body",idx:ph.getAttribute("idx")||"0"};
  }
  function getPlaceholderType(node) { const ph=getPlaceholderEl(node); return ph?.getAttribute("type")||null; }
  function getLocalXfrm(node) {
    const xfrm=first(node,["a\\:xfrm","p\\:xfrm","xfrm"]);
    const off=first(xfrm||node,["a\\:off","off"]); const ext=first(xfrm||node,["a\\:ext","ext"]);
    if(!off||!ext) return null;
    const rot=xfrm?.getAttribute("rot");
    return {
      x:emuToPx(off.getAttribute("x")), y:emuToPx(off.getAttribute("y")),
      w:emuToPx(ext.getAttribute("cx")), h:emuToPx(ext.getAttribute("cy")),
      rot:rot?Number(rot)/60000:0,
      flipH:xfrm?.getAttribute("flipH")==="1", flipV:xfrm?.getAttribute("flipV")==="1"
    };
  }
  function isTinyBox(x) { return !x||x.w<300||x.h<80; }
  function getResolvedXfrm(node, chain=[]) {
    const own=getLocalXfrm(node); const phType=getPlaceholderType(node);
    if(phType&&["title","ctrTitle","subTitle","body"].includes(phType)) {
      for(const ref of chain) { const inh=getLocalXfrm(ref); if(inh&&(isTinyBox(own)||!own)) return inh; }
    }
    if(own) return own;
    for(const ref of chain) { const inh=getLocalXfrm(ref); if(inh) return inh; }
    return null;
  }
  function parseSolidFillColor(node,tc={},fb=null) {
    const sf=first(node,["a\\:solidFill","solidFill"]); if(!sf) return fb; return parseColor(sf,tc,fb);
  }
  function parseGradientFillColor(node,tc={},fb=null) {
    const gf=first(node,["a\\:gradFill","gradFill"]); if(!gf) return null;
    const stops=Array.from(gf.querySelectorAll?gf.querySelectorAll("a\\:gs, gs"):[]);
    if(!stops.length) return fb;
    const lin=first(gf,["a\\:lin","lin"]); const ang=lin?Number(lin.getAttribute("ang")||0)/60000:0;
    const sc=stops.map(s=>{const p=Math.round(Number(s.getAttribute("pos")||0)/1000);const c=parseColor(s,tc,"#FFFFFF");return `${c} ${p}%`;});
    if(sc.length===1) return sc[0].split(" ")[0];
    return `linear-gradient(${Math.round(ang)}deg, ${sc.join(", ")})`;
  }
  function getShapeFillFromNode(spPr,tc,fb=null) {
    if(!spPr) return fb;
    if(first(spPr,["a\\:noFill","noFill"])) return null;
    const s=parseSolidFillColor(spPr,tc,null); if(s) return s;
    const g=parseGradientFillColor(spPr,tc,null); if(g) return g;
    if(first(spPr,["a\\:blipFill","blipFill"])) return "__IMAGE_FILL__";
    return fb;
  }
  function getResolvedShapeFill(node,tc,chain=[]) {
    const own=getShapeFillFromNode(first(node,["p\\:spPr","spPr","a\\:tcPr","tcPr"]),tc,null);
    if(own!==null) return own;
    const styleNode=first(node,["p\\:style","style"]);
    if(styleNode){const fr=first(styleNode,["a\\:fillRef","fillRef"]);if(fr){const c=parseColor(fr,tc,null);if(c) return c;}}
    for(const ref of chain){const i=getShapeFillFromNode(first(ref,["p\\:spPr","spPr","a\\:tcPr","tcPr"]),tc,null);if(i!==null) return i;}
    return null;
  }
  function parseParagraphAlign(pPr) {
    if(!pPr) return null; const a=pPr.getAttribute("algn");
    if(a==="ctr") return "center"; if(a==="r") return "right"; if(a==="just") return "justify"; if(a==="l") return "left";
    return null;
  }
  function parseBullet(pPr) {
    if(!pPr) return null;
    if(pPr.querySelector("a\\:buNone, buNone")) return null;
    const bc=pPr.querySelector("a\\:buChar, buChar"); if(bc) return bc.getAttribute("char")||"•";
    if(pPr.querySelector("a\\:buAutoNum, buAutoNum")) return "auto";
    if(pPr.querySelector("a\\:buFont, buFont")) return "•";
    return null;
  }
  function parseParagraphIndent(pPr) {
    if(!pPr) return 0; const l=parseInt(pPr.getAttribute("lvl")||"0",10); return isNaN(l)?0:l;
  }
  function getTxStylesDefaults(masterDoc, phType) {
    if(!masterDoc) return {};
    const txStyles=first(masterDoc,["p\\:txStyles","txStyles"]); if(!txStyles) return {};
    let levelNode=null;
    if(phType==="title"||phType==="ctrTitle") {
      levelNode=first(first(txStyles,["p\\:titleStyle","titleStyle"]),["a\\:lvl1pPr","lvl1pPr"]);
    } else {
      levelNode=first(first(txStyles,["p\\:bodyStyle","bodyStyle"]),["a\\:lvl1pPr","lvl1pPr"]);
    }
    if(!levelNode) return {};
    const defRPr=first(levelNode,["a\\:defRPr","defRPr"]); if(!defRPr) return {};
    const result={}; const sz=defRPr.getAttribute("sz");
    if(sz) result.fontSize=Math.max(8,Math.round(Number(sz)/100));
    if(defRPr.getAttribute("b")==="1") result.fontWeight="700";
    const latin=first(defRPr,["a\\:latin","latin"]);
    if(latin?.getAttribute("typeface")) result.fontFamilyRaw=latin.getAttribute("typeface");
    result._txStyleColorNode=defRPr;
    return result;
  }
  function getInheritedParagraphDefaultRPr(node, chain=[]) {
    for(const n of [node,...chain]) {
      const ls=first(n,["a\\:lstStyle","lstStyle"]);
      const rpr=first(first(ls,["a\\:lvl1pPr","lvl1pPr"]),["a\\:defRPr","defRPr"]);
      if(rpr) return rpr;
    }
    return null;
  }
  function parseRunStyle(runNode, shapeNode, tc, tf={}, inherited={}, chain=[], txDef={}, defTextColor=null) {
    const style=Object.assign({},inherited);
    if(txDef.fontSize&&!style.fontSize) style.fontSize=txDef.fontSize;
    if(txDef.fontWeight&&!style.fontWeight) style.fontWeight=txDef.fontWeight;
    if(txDef.fontFamilyRaw&&!style.fontFamily){let t=txDef.fontFamilyRaw;t=tf[t]||t;style.fontFamily=t;}
    if(!style.color&&txDef._txStyleColorNode){
      const c=parseColor(txDef._txStyleColorNode,tc,null)||parseSolidFillColor(txDef._txStyleColorNode,tc,null);
      if(c) style.color=c;
    }
    let src=first(runNode,["a\\:rPr","rPr"]);
    if(!src) src=first(shapeNode,["a\\:lstStyle a\\:defPPr a\\:defRPr","lstStyle defPPr defRPr","a\\:defRPr","defRPr"])||null;
    if(!src) src=getInheritedParagraphDefaultRPr(shapeNode,chain);
    if(!src){for(const ref of chain){src=first(ref,["a\\:lstStyle a\\:defPPr a\\:defRPr","lstStyle defPPr defRPr","a\\:defRPr","defRPr"])||getInheritedParagraphDefaultRPr(ref,[]);if(src) break;}}
    if(src){
      const sz=src.getAttribute("sz"); if(sz) style.fontSize=Math.max(8,Math.round(Number(sz)/100));
      if(src.getAttribute("b")==="1") style.fontWeight="700"; else if(src.getAttribute("b")==="0") style.fontWeight="400";
      if(src.getAttribute("i")==="1") style.fontStyle="italic";
      const u=src.getAttribute("u"); if(u&&u!=="none") style.textDecoration="underline"; else if(u==="none") style.textDecoration="none";
      const latin=first(src,["a\\:latin","latin"]);
      if(latin?.getAttribute("typeface")){let t=latin.getAttribute("typeface");t=tf[t]||t;style.fontFamily=t;}
      const color=parseColor(src,tc,null)||parseSolidFillColor(src,tc,null); if(color) style.color=color;
    }
    if(!style.color&&defTextColor) style.color=defTextColor;
    return style;
  }
  function getResolvedTxBody(node, chain=[]) {
    const own=first(node,["p\\:txBody","txBody"]); if(own) return own;
    for(const ref of chain){const t=first(ref,["p\\:txBody","txBody"]);if(t) return t;}
    return null;
  }
  function parseTextRuns(txBody, shapeNode, tc, tf={}, chain=[], txDef={}, defTextColor=null) {
    if(!txBody) return [];
    const paragraphs=directChildren(txBody,["a\\:p","p"]);
    const runs=[]; const autoCounters={};
    for(const p of paragraphs) {
      const pPr=first(p,["a\\:pPr","pPr"]);
      const paraAlign=parseParagraphAlign(pPr)||"left";
      const indentLevel=parseParagraphIndent(pPr);
      const indentPx=indentLevel*18;
      let bulletChar=parseBullet(pPr);
      if(bulletChar==="auto"){autoCounters[indentLevel]=(autoCounters[indentLevel]||0)+1;bulletChar=autoCounters[indentLevel]+".";}
      else if(bulletChar){autoCounters[indentLevel]=0;}
      let pDefRPr=first(pPr,["a\\:defRPr","defRPr"]);
      if(!pDefRPr){for(const ref of chain){const refP=first(first(ref,["p\\:txBody","txBody"]),["a\\:p","p"]);pDefRPr=first(first(refP,["a\\:pPr","pPr"]),["a\\:defRPr","defRPr"]);if(pDefRPr) break;}}
      const pi={textAlign:paraAlign,_indent:indentPx};
      if(txDef.fontSize) pi.fontSize=txDef.fontSize;
      if(txDef.fontWeight) pi.fontWeight=txDef.fontWeight;
      if(!pi.color&&txDef._txStyleColorNode){const c=parseColor(txDef._txStyleColorNode,tc,null)||parseSolidFillColor(txDef._txStyleColorNode,tc,null);if(c) pi.color=c;}
      if(pDefRPr){const sz=pDefRPr.getAttribute("sz");if(sz) pi.fontSize=Math.max(8,Math.round(Number(sz)/100));if(pDefRPr.getAttribute("b")==="1") pi.fontWeight="700";const c=parseColor(pDefRPr,tc,null);if(c) pi.color=c;}
      if(!pi.color&&defTextColor) pi.color=defTextColor;
      const children=Array.from(p.children); let hadRun=false; const paraRuns=[];
      for(const child of children){
        const ln=child.localName;
        if(ln==="r"){const t=first(child,["a\\:t","t"]);if(!t) continue;hadRun=true;paraRuns.push({text:t.textContent||"",style:parseRunStyle(child,shapeNode,tc,tf,pi,chain,txDef,defTextColor)});}
        else if(ln==="br"){hadRun=true;paraRuns.push({text:"\n",style:{textAlign:paraAlign}});}
        else if(ln==="fld"){const t=first(child,["a\\:t","t"]);if(!t) continue;hadRun=true;paraRuns.push({text:t.textContent||"",style:parseRunStyle(child,shapeNode,tc,tf,pi,chain,txDef,defTextColor)});}
      }
      if(!hadRun){runs.push({text:"",style:{textAlign:paraAlign,_indent:indentPx}});}
      else{
        if(bulletChar&&paraRuns.length>0){
          const bs=Object.assign({},paraRuns[0].style);
          runs.push({text:bulletChar+"\u00A0",style:Object.assign({},bs,{_isBullet:true,_indent:indentPx})});
        }
        for(const r of paraRuns){r.style._indent=indentPx;runs.push(r);}
      }
      runs.push({text:"\n",style:{textAlign:paraAlign,_indent:indentPx}});
    }
    if(runs.length&&runs[runs.length-1].text==="\n") runs.pop();
    return runs;
  }
  function textContentFromRuns(runs) { return runs.map(r=>r.text).join("").trim(); }
  function getResolvedBodyPr(node,chain=[]) {
    const bp=first(first(node,["p\\:txBody","txBody"]),["a\\:bodyPr","bodyPr"]); if(bp) return bp;
    for(const ref of chain){const rb=first(first(ref,["p\\:txBody","txBody"]),["a\\:bodyPr","bodyPr"]);if(rb) return rb;}
    return null;
  }
  function getShapeTextBoxStyle(node,tc,chain=[]) {
    const bodyPr=getResolvedBodyPr(node,chain); const style={};
    if(bodyPr){
      const anchor=bodyPr.getAttribute("anchor");
      if(anchor==="ctr") style.justifyContent="center"; else if(anchor==="b") style.justifyContent="flex-end"; else style.justifyContent="flex-start";
      const lI=bodyPr.getAttribute("lIns"),rI=bodyPr.getAttribute("rIns"),tI=bodyPr.getAttribute("tIns"),bI=bodyPr.getAttribute("bIns");
      style.paddingLeft=lI?`${emuToPx(lI)}px`:"9px"; style.paddingRight=rI?`${emuToPx(rI)}px`:"9px";
      style.paddingTop=tI?`${emuToPx(tI)}px`:"5px"; style.paddingBottom=bI?`${emuToPx(bI)}px`:"5px";
      style.wordWrap=bodyPr.getAttribute("wrap")==="none"?"nowrap":"break-word"; style.whiteSpace="pre-wrap";
    }
    const fill=getResolvedShapeFill(node,tc,chain);
    if(fill&&fill!=="__IMAGE_FILL__") style.background=fill;
    return style;
  }
  async function parseBackgroundFromNode(node,tc,zip,relMap) {
    if(!node) return null; const bg=first(node,["p\\:bg","bg"]); if(!bg) return null;
    const bgPr=first(bg,["p\\:bgPr","bgPr"]); const bgRef=first(bg,["p\\:bgRef","bgRef"]);
    if(bgPr){
      if(first(bgPr,["a\\:noFill","noFill"])) return null;
      const s=parseSolidFillColor(bgPr,tc,null); if(s) return {type:"color",value:s};
      const g=parseGradientFillColor(bgPr,tc,null); if(g) return {type:"gradient",value:g};
      const blipFill=first(bgPr,["a\\:blipFill","blipFill"]);
      if(blipFill&&zip&&relMap){
        const blip=first(blipFill,["a\\:blip","blip"]);
        const relId=blip?.getAttribute("r:embed")||blip?.getAttribute("embed");
        const imgPath=relId?relMap.get(relId)?.target:null;
        if(imgPath&&zip.has(imgPath)){const url=await zip.getBlobUrl(imgPath);const stretch=first(blipFill,["a\\:stretch","stretch"]);return{type:"image",value:url,stretch:!!stretch};}
      }
    }
    if(bgRef){const c=parseColor(bgRef,tc,null);if(c) return {type:"color",value:c};}
    return null;
  }
  async function loadTheme(zip) {
    const path="ppt/theme/theme1.xml"; if(!zip.has(path)) return {doc:null,colors:{},fonts:{}};
    const doc=parseXml(await zip.getText(path));
    return {doc,colors:parseThemeColorMap(doc),fonts:parseThemeFontMap(doc)};
  }
  function isMasterTemplateOnlyShape(node) {
    const ph=getPlaceholderEl(node); if(!ph) return false;
    const spPr=first(node,["p\\:spPr","spPr"]);
    if(spPr){const nf=first(spPr,["a\\:noFill","noFill"]);if(!nf){if(first(spPr,["a\\:solidFill","solidFill"])||first(spPr,["a\\:gradFill","gradFill"])||first(spPr,["a\\:blipFill","blipFill"])) return false;}}
    return true;
  }
  function shapeHasRealText(node) {
    const txBody=first(node,["p\\:txBody","txBody"]); if(!txBody) return false;
    return Array.from(txBody.querySelectorAll?txBody.querySelectorAll("a\\:r, r"):[]).some(r=>{const t=first(r,["a\\:t","t"]);return t&&t.textContent.trim().length>0;});
  }
  function getBlipFillImageRel(node) {
    const blip=first(first(node,["a\\:blipFill","blipFill"]),["a\\:blip","blip"]);
    return blip?.getAttribute("r:embed")||blip?.getAttribute("embed")||null;
  }
  function getShapeBorder(spPr,tc) {
    const ln=first(spPr,["a\\:ln","ln"]); if(!ln) return null;
    if(first(ln,["a\\:noFill","noFill"])) return null;
    const c=parseSolidFillColor(ln,tc,null)||"#000000";
    const w=ln.getAttribute("w"); const px=w?Math.max(1,Math.round(Number(w)/9525)):1;
    return `${px}px solid ${c}`;
  }
  function buildInheritanceChain(node,refs=[]) { return refs.filter(r=>r&&r!==node); }

  async function processShapeNode(node, local, rels, theme, zip, options={}) {
    const {offsetX=0,offsetY=0,skipPlaceholders=false,zIndex=1,placeholderRefs=[],masterDoc=null}=options;
    const defTextColor=theme.colors["dk1"]||theme.colors["tx1"]||null;
    const elements=[]; const chain=buildInheritanceChain(node,placeholderRefs);

    if(local==="sp"){
      if(skipPlaceholders&&isMasterTemplateOnlyShape(node)) return elements;
      const xfrm=getResolvedXfrm(node,chain); if(!xfrm) return elements;
      const x=xfrm.x+offsetX,y=xfrm.y+offsetY;
      const txBody=getResolvedTxBody(node,chain);
      const fill=getResolvedShapeFill(node,theme.colors,chain);
      const spPr=first(node,["p\\:spPr","spPr"])||first(chain[0],["p\\:spPr","spPr"]);
      const prstGeom=first(spPr,["a\\:prstGeom","prstGeom"]);
      const geomPreset=prstGeom?.getAttribute("prst")||"rect";
      let br="0"; if(geomPreset==="roundRect") br="8px"; else if(geomPreset==="ellipse") br="50%";
      const border=spPr?getShapeBorder(spPr,theme.colors):null;
      if(fill&&fill!=="__IMAGE_FILL__") elements.push({type:"shape",shapeType:geomPreset,x,y,w:xfrm.w,h:xfrm.h,fill,borderRadius:br,border,rot:xfrm.rot,flipH:xfrm.flipH,flipV:xfrm.flipV,zIndex});
      if(fill==="__IMAGE_FILL__"){
        const rid=getBlipFillImageRel(spPr); const ip=rid?rels.get(rid)?.target:null;
        if(ip&&zip.has(ip)){const src=await zip.getBlobUrl(ip);elements.push({type:"imageFillShape",x,y,w:xfrm.w,h:xfrm.h,src,borderRadius:br,border,rot:xfrm.rot,flipH:xfrm.flipH,flipV:xfrm.flipV,zIndex});}
      }
      if(txBody){
        const isPhShape=!!getPlaceholderEl(node);
        const shouldRenderText=!skipPlaceholders||!isPhShape||shapeHasRealText(node)||chain.some(shapeHasRealText);
        if(shouldRenderText){
          const phType=getPlaceholderType(node)||(chain.length?getPlaceholderType(chain[0]):null);
          const txDef=getTxStylesDefaults(masterDoc,phType);
          const runs=parseTextRuns(txBody,node,theme.colors,theme.fonts,chain,txDef,defTextColor);
          const text=textContentFromRuns(runs);
          if(text||runs.length){
            const boxStyle=getShapeTextBoxStyle(node,theme.colors,chain);
            elements.push({type:"text",x,y,w:xfrm.w,h:xfrm.h,text,runs,boxStyle,rot:xfrm.rot,flipH:xfrm.flipH,flipV:xfrm.flipV,zIndex:zIndex+1});
          }
        }
      }
    }
    if(local==="pic"){
      const xfrm=getResolvedXfrm(node,chain);
      const blip=first(node,["a\\:blip","blip"]);
      const rid=blip?.getAttribute("r:embed")||blip?.getAttribute("embed");
      const ip=rid?rels.get(rid)?.target:null;
      if(!xfrm||!ip) return elements;
      let src=null; try{src=await zip.getBlobUrl(ip);}catch(e){return elements;}
      const srcRect=first(node,["a\\:srcRect","srcRect"]);
      let crop=null;
      if(srcRect){crop={l:Number(srcRect.getAttribute("l")||0)/100000,r:Number(srcRect.getAttribute("r")||0)/100000,t:Number(srcRect.getAttribute("t")||0)/100000,b:Number(srcRect.getAttribute("b")||0)/100000};}
      elements.push({type:"image",x:xfrm.x+offsetX,y:xfrm.y+offsetY,w:xfrm.w,h:xfrm.h,src,crop,rot:xfrm.rot,flipH:xfrm.flipH,flipV:xfrm.flipV,zIndex});
    }
    if(local==="grpSp"){
      const gx=getResolvedXfrm(node,chain)||{x:0,y:0}; let ci=0;
      for(const child of Array.from(node.children)){
        const cl=child.localName;
        if(["sp","pic","grpSp","graphicFrame","cxnSp"].includes(cl)){
          elements.push(...await processShapeNode(child,cl,rels,theme,zip,{offsetX:offsetX+(gx.x||0),offsetY:offsetY+(gx.y||0),skipPlaceholders,zIndex:zIndex+ci,placeholderRefs,masterDoc}));
          ci+=5;
        }
      }
    }
    if(local==="graphicFrame"){
      const xfrm=getResolvedXfrm(node,chain); if(!xfrm) return elements;
      const tbl=first(node,["a\\:tbl","tbl"]);
      if(tbl){const te=await parseTable(tbl,node,theme,xfrm,offsetX,offsetY,zIndex);if(te) elements.push(te);}
    }
    if(local==="cxnSp"){
      const xfrm=getResolvedXfrm(node,chain); if(!xfrm) return elements;
      const spPr=first(node,["p\\:spPr","spPr"]); const ln=first(spPr,["a\\:ln","ln"]);
      let lc="#000000",lw=1;
      if(ln){const c=parseSolidFillColor(ln,theme.colors,null);if(c) lc=c;const w=ln.getAttribute("w");if(w) lw=Math.max(1,Math.round(Number(w)/9525));}
      elements.push({type:"line",x:xfrm.x+offsetX,y:xfrm.y+offsetY,w:xfrm.w,h:xfrm.h,color:lc,lineWidth:lw,rot:xfrm.rot,flipH:xfrm.flipH,flipV:xfrm.flipV,zIndex});
    }
    return elements;
  }

  async function parseTable(tbl,frameNode,theme,xfrm,offsetX,offsetY,zIndex) {
    const rows=Array.from(tbl.querySelectorAll?tbl.querySelectorAll("a\\:tr, tr"):[]); if(!rows.length) return null;
    const tableData=rows.map(tr=>Array.from(tr.querySelectorAll?tr.querySelectorAll("a\\:tc, tc"):[]).map(tc=>{
      const txBody=first(tc,["a\\:txBody","txBody"]);
      const runs=txBody?parseTextRuns(txBody,tc,theme.colors,theme.fonts):[];
      const fill=getResolvedShapeFill(tc,theme.colors,[]);
      const tcPr=first(tc,["a\\:tcPr","tcPr"]);
      return{text:textContentFromRuns(runs),runs,fill,colspan:Number(tcPr?.getAttribute("gridSpan")||1),rowspan:Number(tcPr?.getAttribute("rowSpan")||1)};
    }));
    return{type:"table",x:xfrm.x+offsetX,y:xfrm.y+offsetY,w:xfrm.w,h:xfrm.h,rows:tableData,zIndex};
  }

  function applyTransform(el,xfrm) {
    if(!xfrm) return; const t=[];
    if(xfrm.rot) t.push(`rotate(${xfrm.rot}deg)`);
    if(xfrm.flipH) t.push("scaleX(-1)"); if(xfrm.flipV) t.push("scaleY(-1)");
    if(t.length){el.style.transform=t.join(" ");el.style.transformOrigin="center center";}
  }

  function renderRunsInto(container, runs) {
    const lines=[]; let cur=[];
    for(const run of runs){if(run.text==="\n"){lines.push(cur);cur=[];}else cur.push(run);}
    lines.push(cur);
    for(const lineRuns of lines){
      if(lineRuns.length===0){
        const div=document.createElement("div");
        div.style.cssText="display:block;width:100%;line-height:1.2;min-height:0.6em;";
        container.appendChild(div); continue;
      }
      const indent=lineRuns[0]?.style?._indent||0;
      const lineDiv=document.createElement("div");
      lineDiv.style.cssText=`display:flex;width:100%;line-height:1.2;margin-bottom:2px;${indent>0?`padding-left:${indent}px;`:""}`;
      const textDiv=document.createElement("div");
      textDiv.style.cssText="flex:1;min-width:0;";
      textDiv.style.textAlign=lineRuns.find(r=>r.style?.textAlign)?.style?.textAlign||"left";
      for(const run of lineRuns){
        const span=document.createElement("span");
        span.textContent=run.text;
        const s=run.style||{};
        if(s.fontSize) span.style.fontSize=`${s.fontSize}px`;
        if(s.fontWeight) span.style.fontWeight=s.fontWeight;
        if(s.fontStyle) span.style.fontStyle=s.fontStyle;
        if(s.textDecoration) span.style.textDecoration=s.textDecoration;
        span.style.fontFamily=s.fontFamily?`"${s.fontFamily}", Arial, sans-serif`:"Arial, sans-serif";
        if(s.color) span.style.color=s.color;
        textDiv.appendChild(span);
      }
      lineDiv.appendChild(textDiv);
      container.appendChild(lineDiv);
    }
  }

  function applyCropToImage(img,el) {
    if(!el.crop){img.style.width="100%";img.style.height="100%";img.style.objectFit="cover";img.style.objectPosition="center center";return;}
    const{l,r,t,b}=el.crop;
    const sw=Math.max(0.0001,1-l-r),sh=Math.max(0.0001,1-t-b);
    img.style.position="absolute"; img.style.width=`${el.w/sw}px`; img.style.height=`${el.h/sh}px`;
    img.style.left=`${-(el.w*l)/sw}px`; img.style.top=`${-(el.h*t)/sh}px`; img.style.objectFit="fill";
  }

  async function parsePptx(arrayBuffer) {
    const zip=await new SimpleZipReader(arrayBuffer).load();
    const theme=await loadTheme(zip);
    const presentationDoc=parseXml(await zip.getText("ppt/presentation.xml"));
    const presRels=parseRelationships(await zip.getText("ppt/_rels/presentation.xml.rels"),"ppt");
    const sldSz=first(presentationDoc,["p\\:sldSz","sldSz"]);
    const slideWidth=emuToPx(sldSz?.getAttribute("cx")||12192000);
    const slideHeight=emuToPx(sldSz?.getAttribute("cy")||6858000);
    const slidePaths=qsa(presentationDoc,"p\\:sldId, sldId").map(n=>n.getAttribute("r:id")).map(rid=>presRels.get(rid)?.target).filter(Boolean);
    const slides=[];
    for(let index=0;index<slidePaths.length;index++){
      const slidePath=slidePaths[index];
      const slideDoc=parseXml(await zip.getText(slidePath));
      const relsPath=slidePath.replace("ppt/slides/","ppt/slides/_rels/")+".rels";
      const slideRels=zip.has(relsPath)?parseRelationships(await zip.getText(relsPath),"ppt/slides"):new Map();
      let layoutDoc=null,layoutRels=new Map(),masterDoc=null,masterRels=new Map();
      const slideLayoutRel=Array.from(slideRels.values()).find(r=>/slideLayout/i.test(r.type));
      if(slideLayoutRel?.target&&zip.has(slideLayoutRel.target)){
        layoutDoc=parseXml(await zip.getText(slideLayoutRel.target));
        const lrp=slideLayoutRel.target.replace("ppt/slideLayouts/","ppt/slideLayouts/_rels/")+".rels";
        if(zip.has(lrp)) layoutRels=parseRelationships(await zip.getText(lrp),"ppt/slideLayouts");
        const masterRel=Array.from(layoutRels.values()).find(r=>/slideMaster/i.test(r.type));
        if(masterRel?.target&&zip.has(masterRel.target)){
          masterDoc=parseXml(await zip.getText(masterRel.target));
          const mrp=masterRel.target.replace("ppt/slideMasters/","ppt/slideMasters/_rels/")+".rels";
          if(zip.has(mrp)) masterRels=parseRelationships(await zip.getText(mrp),"ppt/slideMasters");
        }
      }
      const slideBg=await parseBackgroundFromNode(first(slideDoc,["p\\:cSld","cSld"]),theme.colors,zip,slideRels);
      const layoutBg=await parseBackgroundFromNode(first(layoutDoc,["p\\:cSld","cSld"]),theme.colors,zip,layoutRels);
      const masterBg=await parseBackgroundFromNode(first(masterDoc,["p\\:cSld","cSld"]),theme.colors,zip,masterRels);
      const background=slideBg??layoutBg??masterBg;
      const elements=[]; let zCounter=1;
      const slideSpTree=first(slideDoc,["p\\:spTree","spTree"]);
      const layoutSpTree=first(layoutDoc,["p\\:spTree","spTree"]);
      const masterSpTree=first(masterDoc,["p\\:spTree","spTree"]);
      const masterPhMap=new Map();
      if(masterSpTree){for(const c of Array.from(masterSpTree.children||[])){const s=getPlaceholderSignature(c);if(s) masterPhMap.set(`${s.type}:${s.idx}`,c);}}
      const layoutPhMap=new Map();
      if(layoutSpTree){for(const c of Array.from(layoutSpTree.children||[])){const s=getPlaceholderSignature(c);if(s) layoutPhMap.set(`${s.type}:${s.idx}`,c);}}
      if(masterSpTree){for(const n of Array.from(masterSpTree.children)){const l=n.localName;if(["sp","pic","grpSp","graphicFrame","cxnSp"].includes(l)){elements.push(...await processShapeNode(n,l,masterRels,theme,zip,{offsetX:0,offsetY:0,skipPlaceholders:true,zIndex:zCounter,placeholderRefs:[],masterDoc}));zCounter+=10;}}}
      if(layoutSpTree){for(const n of Array.from(layoutSpTree.children)){const l=n.localName;if(["sp","pic","grpSp","graphicFrame","cxnSp"].includes(l)){const s=getPlaceholderSignature(n);const mm=s?masterPhMap.get(`${s.type}:${s.idx}`)||null:null;elements.push(...await processShapeNode(n,l,layoutRels,theme,zip,{offsetX:0,offsetY:0,skipPlaceholders:true,zIndex:zCounter,placeholderRefs:mm?[mm]:[],masterDoc}));zCounter+=10;}}}
      for(const n of slideSpTree?Array.from(slideSpTree.children):[]){
        const l=n.localName; if(!["sp","pic","grpSp","graphicFrame","cxnSp"].includes(l)) continue;
        const s=getPlaceholderSignature(n);
        const lm=s?layoutPhMap.get(`${s.type}:${s.idx}`)||null:null;
        const mm=s?masterPhMap.get(`${s.type}:${s.idx}`)||null:null;
        const refs=[]; if(lm) refs.push(lm); if(mm) refs.push(mm);
        elements.push(...await processShapeNode(n,l,slideRels,theme,zip,{offsetX:0,offsetY:0,skipPlaceholders:false,zIndex:zCounter,placeholderRefs:refs,masterDoc}));
        zCounter+=10;
      }
      elements.sort((a,b)=>(a.zIndex||0)-(b.zIndex||0));
      const titleCand=elements.find(e=>e.type==="text"&&e.text&&e.text.length<180);
      slides.push({index,path:slidePath,title:titleCand?.text||`Slide ${index+1}`,width:slideWidth,height:slideHeight,background,elements});
    }
    return{slideWidth,slideHeight,slides,themeColors:theme.colors,zip};
  }

  function renderSlide(slide, mount, options={}) {
    const scale=options.scale||1;
    mount.innerHTML="";
    // Wrapper sized to SCALED dimensions — eliminates the bottom gap
    const wrapper=document.createElement("div");
    wrapper.style.cssText=`width:${Math.round(slide.width*scale)}px;height:${Math.round(slide.height*scale)}px;position:relative;overflow:hidden;`;
    const host=document.createElement("div");
    host.className="slide-host";
    host.style.cssText=`width:${slide.width}px;height:${slide.height}px;transform:scale(${scale});transform-origin:top left;position:absolute;top:0;left:0;`;
    const canvas=document.createElement("div");
    canvas.className="slide-canvas";
    canvas.style.cssText=`position:relative;width:${slide.width}px;height:${slide.height}px;overflow:hidden;background-color:#FFFFFF;`;
    const bg=slide.background;
    if(!bg||bg.type==="color") canvas.style.background=bg?bg.value:"#FFFFFF";
    else if(bg.type==="gradient") canvas.style.background=bg.value;
    else if(bg.type==="image"){canvas.style.backgroundImage=`url('${bg.value}')`;canvas.style.backgroundSize=bg.stretch?"100% 100%":"cover";canvas.style.backgroundPosition="center center";canvas.style.backgroundRepeat="no-repeat";}
    const layer=document.createElement("div");
    layer.className="slide-layer";
    layer.style.cssText="position:relative;width:100%;height:100%;";
    for(const el of slide.elements){
      if(el.type==="shape"){
        const div=document.createElement("div"); div.className="slide-shape";
        div.style.cssText=`position:absolute;left:${el.x}px;top:${el.y}px;width:${el.w}px;height:${el.h}px;border-radius:${el.borderRadius||"0"};z-index:${el.zIndex||1};`;
        if(el.border) div.style.border=el.border;
        div.style.background=String(el.fill).startsWith("linear-gradient")?el.fill:(el.fill||"transparent");
        applyTransform(div,el); layer.appendChild(div);
      }
      if(el.type==="imageFillShape"){
        const wrap=document.createElement("div"); wrap.className="slide-image-fill-shape";
        wrap.style.cssText=`position:absolute;left:${el.x}px;top:${el.y}px;width:${el.w}px;height:${el.h}px;overflow:hidden;border-radius:${el.borderRadius||"0"};z-index:${el.zIndex||1};`;
        if(el.border) wrap.style.border=el.border;
        const img=document.createElement("img"); img.src=el.src; img.alt=""; img.style.cssText="width:100%;height:100%;object-fit:cover;display:block;";
        wrap.appendChild(img); applyTransform(wrap,el); layer.appendChild(wrap);
      }
      if(el.type==="text"){
        const div=document.createElement("div"); div.className="slide-text";
        div.style.cssText=`position:absolute;left:${el.x}px;top:${el.y}px;width:${el.w}px;height:${el.h}px;display:flex;flex-direction:column;justify-content:${el.boxStyle?.justifyContent||"flex-start"};padding:${el.boxStyle?.paddingTop||"5px"} ${el.boxStyle?.paddingRight||"9px"} ${el.boxStyle?.paddingBottom||"5px"} ${el.boxStyle?.paddingLeft||"9px"};white-space:pre-wrap;overflow:visible;box-sizing:border-box;z-index:${el.zIndex||2};`;
        if(el.boxStyle?.background) div.style.background=el.boxStyle.background;
        applyTransform(div,el); renderRunsInto(div,el.runs||[]); layer.appendChild(div);
      }
      if(el.type==="image"){
        const wrap=document.createElement("div"); wrap.className="slide-image-wrap";
        wrap.style.cssText=`position:absolute;left:${el.x}px;top:${el.y}px;width:${el.w}px;height:${el.h}px;overflow:hidden;z-index:${el.zIndex||1};`;
        const img=document.createElement("img"); img.className="slide-image"; img.src=el.src; img.alt="";
        applyCropToImage(img,el); wrap.appendChild(img); applyTransform(wrap,el); layer.appendChild(wrap);
      }
      if(el.type==="line"){
        const svg=document.createElementNS("http://www.w3.org/2000/svg","svg");
        svg.style.cssText=`position:absolute;left:${el.x}px;top:${el.y}px;width:${Math.max(1,el.w)}px;height:${Math.max(1,el.h)}px;overflow:visible;z-index:${el.zIndex||1};`;
        const line=document.createElementNS("http://www.w3.org/2000/svg","line");
        line.setAttribute("x1",el.flipH?el.w:0); line.setAttribute("y1",el.flipV?el.h:0);
        line.setAttribute("x2",el.flipH?0:el.w); line.setAttribute("y2",el.flipV?0:el.h);
        line.setAttribute("stroke",el.color||"#000000"); line.setAttribute("stroke-width",el.lineWidth||1);
        svg.appendChild(line); applyTransform(svg,el); layer.appendChild(svg);
      }
      if(el.type==="table"){
        const tw=document.createElement("div");
        tw.style.cssText=`position:absolute;left:${el.x}px;top:${el.y}px;width:${el.w}px;height:${el.h}px;overflow:hidden;z-index:${el.zIndex||1};`;
        const table=document.createElement("table");
        table.style.cssText="width:100%;height:100%;border-collapse:collapse;table-layout:fixed;";
        for(const row of el.rows){
          const tr=document.createElement("tr");
          for(const cell of row){
            const td=document.createElement("td");
            td.style.cssText="border:1px solid #ccc;padding:2px 4px;vertical-align:middle;overflow:hidden;font-size:12px;line-height:1.2;";
            if(cell.fill&&cell.fill!=="__IMAGE_FILL__") td.style.background=cell.fill;
            if(cell.colspan>1) td.setAttribute("colspan",cell.colspan);
            if(cell.rowspan>1) td.setAttribute("rowspan",cell.rowspan);
            renderRunsInto(td,cell.runs||[]); tr.appendChild(td);
          }
          table.appendChild(tr);
        }
        tw.appendChild(table); layer.appendChild(tw);
      }
    }
    canvas.appendChild(layer); host.appendChild(canvas); wrapper.appendChild(host); mount.appendChild(wrapper);
    return host;
  }

  function renderThumbnail(slide, size=168) {
    const canvas=document.createElement("canvas"); const ratio=slide.height/slide.width;
    canvas.width=size; canvas.height=Math.round(size*ratio);
    const ctx=canvas.getContext("2d"); const bg=slide.background;
    ctx.fillStyle=((!bg||bg.type==="color")?bg?.value:"") ||"#FFFFFF"; ctx.fillRect(0,0,canvas.width,canvas.height);
    const sx=canvas.width/slide.width,sy=canvas.height/slide.height;
    for(const el of slide.elements){
      if(el.type==="shape"){ctx.fillStyle=el.fill&&!String(el.fill).startsWith("linear-gradient")?el.fill:"#CCCCCC";ctx.fillRect(el.x*sx,el.y*sy,el.w*sx,el.h*sy);}
      else if(el.type==="text"){const br=(el.runs||[]).find(r=>r.text&&r.text!=="\n")||{style:{}};ctx.fillStyle=br.style.color||"#111111";ctx.font=`${Math.max(6,Math.round((br.style.fontSize||20)*sy))}px sans-serif`;ctx.textBaseline="top";drawWrappedText(ctx,el.text,el.x*sx,el.y*sy,el.w*sx,Math.max(8,(br.style.fontSize||20)*sy*1.05),br.style.textAlign||"left");}
    }
    return canvas;
  }
  function drawWrappedText(ctx,text,x,y,maxWidth,lineHeight,textAlign="left") {
    const lines=String(text||"").split(/\n/); let cy=y; ctx.textAlign=textAlign;
    function dl(line){let dx=x;if(textAlign==="center") dx=x+maxWidth/2;if(textAlign==="right") dx=x+maxWidth;ctx.fillText(line,dx,cy,maxWidth);cy+=lineHeight;}
    for(const line of lines){const words=line.split(/\s+/).filter(Boolean);let cur="";for(const w of words){const t=cur?`${cur} ${w}`:w;if(ctx.measureText(t).width>maxWidth&&cur){dl(cur);cur=w;}else cur=t;}if(cur) dl(cur); else cy+=lineHeight;}
  }

  window.PptxPhase1={parsePptx,renderSlide,renderThumbnail};
})();