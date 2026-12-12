import { r as Gu, S as MC, R as LC, a as Hm, b as FC, c as UC, d as qC, W as zC, E as Ku, t as Ze, w as qr } from "./setupContext-DcZmzUDt.js";
function jC(e, t) {
  return ((...r) => {
    const i = Gu();
    return i ? i.initWixModules(e, t).apply(void 0, r) : e.apply(void 0, r);
  });
}
function WC(e) {
  const t = ((...r) => {
    const i = Gu();
    return i ? i.initWixModules(e).apply(void 0, r) : () => ({
      slug: e.type
    });
  });
  return t.__type = e.__type, t.type = e.type, t.isDomainEvent = e.isDomainEvent, t.transformations = e.transformations, t;
}
function Ye(e, t = !1) {
  return jC(e, t);
}
function oa(e, t) {
  const r = Gm(e);
  return Object.entries(r).some(([i, s]) => i.includes(".") || Array.isArray(s) && s.some((a) => typeof a == "object")), Object.entries(r).reduce((i, [s, a]) => ((Array.isArray(a) ? a : [a]).forEach((l) => {
    l == null || Array.isArray(a) && typeof l == "object" || i.append(s, l);
  }), i), new URLSearchParams());
}
function Vm(e) {
  const t = QC(e.host), r = tP(t, e.domainToMappings), i = oP(e.protoPath, e.data || {});
  return cP(i, r);
}
function Gm(e, t = "") {
  const r = {};
  return Object.entries(e).forEach(([i, s]) => {
    const a = s !== null && typeof s == "object" && !Array.isArray(s), c = BC(t, i);
    if (a) {
      const l = Gm(s, c);
      Object.assign(r, l);
    } else
      r[c] = s;
  }), r;
}
function BC(e, t) {
  return `${e}${e ? "." : ""}${t}`;
}
const HC = ["wix.com", "editorx.com"], VC = "_", GC = new RegExp(`\\.(${HC.join("|")})$`), KC = ["42.wixprod.net", "uw2-edt-1.wixprod.net"], ZC = "dev.wix-code.com", YC = /{(.*)}/, JC = new RegExp(`\\.(${KC.join("|")})$`), XC = new RegExp(`.*\\.${ZC}$`);
function QC(e) {
  return eP(e).replace(GC, "._base_domain_").replace(JC, "._api_base_domain_").replace(XC, "*.dev.wix-code.com");
}
function eP(e) {
  return e.replace("create.editorx.com", "editor.editorx.com");
}
function tP(e, t) {
  const r = t[e] || t[VC];
  if (r)
    return r;
  const i = rP(e, t);
  return !i && nP(e) ? t[iP] : i ?? [];
}
function rP(e, t) {
  return Object.entries(t).find(([r]) => {
    const [, ...i] = e.split(".");
    return i.join(".") === r;
  })?.[1];
}
function nP(e) {
  return !!e.match(/\._base_domain_$/);
}
const iP = "www._base_domain_";
function oP(e, t) {
  return e.split("/").map((r) => sP(r, t)).join("/");
}
function sP(e, t) {
  const r = e.match(YC) || [], i = r[1];
  if (i) {
    const s = e.replace(r[0], "");
    return aP(t, i, e, s);
  }
  return e;
}
function aP(e, t, r, i) {
  let s = e;
  for (const a of t.split(".")) {
    if (!s)
      return r;
    s = s[a];
  }
  return `${s}${i}`;
}
function cP(e, t) {
  const r = t?.find((i) => e.startsWith(i.destPath));
  return r ? r.srcPath + e.slice(r.destPath.length) : e;
}
function Km(e, t, r) {
  const i = (a) => r.includes(a), s = (a, c) => {
    if (Array.isArray(a))
      a.forEach((l) => {
        s(l, c);
      });
    else if (typeof a == "object" && a !== null) {
      const l = a;
      Object.keys(l).forEach((d) => {
        const m = c === "" ? d : `${c}.${d}`;
        if (i(m))
          return;
        const h = uP(d, t);
        h !== d && !(h in l) && (l[h] = l[d], delete l[d]), s(l[h], m);
      });
    }
  };
  return s(e, ""), e;
}
function uP(e, t) {
  let r;
  return e.includes(".") ? r = e.split(".").map((a) => t[a] ?? a).join(".") : r = t[e] ?? e, r;
}
function Je(e, t = []) {
  return Km(e, MC, t);
}
function Ve(e, t = []) {
  return Km(e, LC, t);
}
function eo(e) {
  return e?.toISOString();
}
function Xe(e) {
  return e ? new Date(e) : void 0;
}
function Vi(e, { path: t, isRepeated: r, isMap: i }, s) {
  const a = t.split(".");
  if (a.length === 1 && t in e)
    return e[t] = r ? e[t].map(s) : i ? Object.fromEntries(Object.entries(e[t]).map(([d, m]) => [d, s(m)])) : s(e[t]), e;
  const [c, ...l] = a;
  if (c.endsWith("{}")) {
    const d = c.slice(0, -2);
    e[d] = Object.fromEntries(Object.entries(e[d]).map(([m, h]) => [
      m,
      Vi(h, { path: l.join("."), isRepeated: r, isMap: i }, s)
    ]));
  } else Array.isArray(e[c]) ? e[c] = e[c].map((d) => Vi(d, { path: l.join("."), isRepeated: r, isMap: i }, s)) : c in e && typeof e[c] == "object" && e[c] !== null ? e[c] = Vi(e[c], { path: l.join("."), isRepeated: r, isMap: i }, s) : c === "*" && Object.keys(e).reduce((d, m) => (d[m] = Vi(e[m], { path: l.join("."), isRepeated: r, isMap: i }, s), d), e);
  return e;
}
function fe(e, t) {
  return t.reduce((r, { paths: i, transformFn: s }) => i.reduce((a, c) => Vi(a, c, s), r), e);
}
function Zu(e) {
  return WC(e);
}
function Bn(e) {
  return isFinite(e) ? e : e.toString();
}
function Qe(e) {
  return e === "NaN" ? NaN : e === "Infinity" ? 1 / 0 : e === "-Infinity" ? -1 / 0 : e;
}
function to(e) {
  return e && Hm({
    city: e.city,
    hint: e.hint,
    subdivision: e.subdivision,
    country: e.country,
    postalCode: e.postalCode,
    formattedAddress: e.formatted,
    geocode: e.location,
    addressLine: e.addressLine1,
    addressLine2: e.addressLine2,
    streetAddress: e.streetAddress && {
      name: e.streetAddress.name,
      number: e.streetAddress.number,
      apt: e.streetAddress.apt,
      formattedAddressLine: e.streetAddress.formattedAddressLine
    }
  });
}
function et(e) {
  return e && Hm({
    formatted: e.formattedAddress,
    location: e.geocode,
    addressLine1: e.addressLine,
    addressLine2: e.addressLine2,
    streetAddress: e.streetAddress && {
      name: e.streetAddress.name,
      number: e.streetAddress.number,
      apt: e.streetAddress.apt,
      formattedAddressLine: e.streetAddress.formattedAddressLine
    },
    hint: e.hint,
    city: e.city,
    subdivision: e.subdivision,
    country: e.country,
    postalCode: e.postalCode,
    countryFullname: e.countryFullname,
    subdivisionFullname: e.subdivisionFullname
  });
}
(function() {
  const t = document.createElement("link").relList;
  if (t && t.supports && t.supports("modulepreload"))
    return;
  for (const s of document.querySelectorAll('link[rel="modulepreload"]'))
    i(s);
  new MutationObserver((s) => {
    for (const a of s)
      if (a.type === "childList")
        for (const c of a.addedNodes)
          c.tagName === "LINK" && c.rel === "modulepreload" && i(c);
  }).observe(document, { childList: !0, subtree: !0 });
  function r(s) {
    const a = {};
    return s.integrity && (a.integrity = s.integrity), s.referrerPolicy && (a.referrerPolicy = s.referrerPolicy), s.crossOrigin === "use-credentials" ? a.credentials = "include" : s.crossOrigin === "anonymous" ? a.credentials = "omit" : a.credentials = "same-origin", a;
  }
  function i(s) {
    if (s.ep)
      return;
    s.ep = !0;
    const a = r(s);
    fetch(s.href, a);
  }
})();
const lP = Object.freeze({
  status: "aborted"
});
function H(e, t, r) {
  function i(l, d) {
    if (l._zod || Object.defineProperty(l, "_zod", {
      value: {
        def: d,
        constr: c,
        traits: /* @__PURE__ */ new Set()
      },
      enumerable: !1
    }), l._zod.traits.has(e))
      return;
    l._zod.traits.add(e), t(l, d);
    const m = c.prototype, h = Object.keys(m);
    for (let y = 0; y < h.length; y++) {
      const g = h[y];
      g in l || (l[g] = m[g].bind(l));
    }
  }
  const s = r?.Parent ?? Object;
  class a extends s {
  }
  Object.defineProperty(a, "name", { value: e });
  function c(l) {
    var d;
    const m = r?.Parent ? new a() : this;
    i(m, l), (d = m._zod).deferred ?? (d.deferred = []);
    for (const h of m._zod.deferred)
      h();
    return m;
  }
  return Object.defineProperty(c, "init", { value: i }), Object.defineProperty(c, Symbol.hasInstance, {
    value: (l) => r?.Parent && l instanceof r.Parent ? !0 : l?._zod?.traits?.has(e)
  }), Object.defineProperty(c, "name", { value: e }), c;
}
class pi extends Error {
  constructor() {
    super("Encountered Promise during synchronous parse. Use .parseAsync() instead.");
  }
}
class Zm extends Error {
  constructor(t) {
    super(`Encountered unidirectional transform during encode: ${t}`), this.name = "ZodEncodeError";
  }
}
const Ym = {};
function En(e) {
  return Ym;
}
function Jm(e) {
  const t = Object.values(e).filter((i) => typeof i == "number");
  return Object.entries(e).filter(([i, s]) => t.indexOf(+i) === -1).map(([i, s]) => s);
}
function Tu(e, t) {
  return typeof t == "bigint" ? t.toString() : t;
}
function sa(e) {
  return {
    get value() {
      {
        const t = e();
        return Object.defineProperty(this, "value", { value: t }), t;
      }
    }
  };
}
function Yu(e) {
  return e == null;
}
function Ju(e) {
  const t = e.startsWith("^") ? 1 : 0, r = e.endsWith("$") ? e.length - 1 : e.length;
  return e.slice(t, r);
}
function dP(e, t) {
  const r = (e.toString().split(".")[1] || "").length, i = t.toString();
  let s = (i.split(".")[1] || "").length;
  if (s === 0 && /\d?e-\d?/.test(i)) {
    const d = i.match(/\d?e-(\d?)/);
    d?.[1] && (s = Number.parseInt(d[1]));
  }
  const a = r > s ? r : s, c = Number.parseInt(e.toFixed(a).replace(".", "")), l = Number.parseInt(t.toFixed(a).replace(".", ""));
  return c % l / 10 ** a;
}
const hh = Symbol("evaluating");
function We(e, t, r) {
  let i;
  Object.defineProperty(e, t, {
    get() {
      if (i !== hh)
        return i === void 0 && (i = hh, i = r()), i;
    },
    set(s) {
      Object.defineProperty(e, t, {
        value: s
        // configurable: true,
      });
    },
    configurable: !0
  });
}
function Hn(e, t, r) {
  Object.defineProperty(e, t, {
    value: r,
    writable: !0,
    enumerable: !0,
    configurable: !0
  });
}
function Sn(...e) {
  const t = {};
  for (const r of e) {
    const i = Object.getOwnPropertyDescriptors(r);
    Object.assign(t, i);
  }
  return Object.defineProperties({}, t);
}
function ph(e) {
  return JSON.stringify(e);
}
function fP(e) {
  return e.toLowerCase().trim().replace(/[^\w\s-]/g, "").replace(/[\s_-]+/g, "-").replace(/^-+|-+$/g, "");
}
const Xm = "captureStackTrace" in Error ? Error.captureStackTrace : (...e) => {
};
function Ji(e) {
  return typeof e == "object" && e !== null && !Array.isArray(e);
}
const hP = sa(() => {
  if (typeof navigator < "u" && navigator?.userAgent?.includes("Cloudflare"))
    return !1;
  try {
    const e = Function;
    return new e(""), !0;
  } catch {
    return !1;
  }
});
function mi(e) {
  if (Ji(e) === !1)
    return !1;
  const t = e.constructor;
  if (t === void 0 || typeof t != "function")
    return !0;
  const r = t.prototype;
  return !(Ji(r) === !1 || Object.prototype.hasOwnProperty.call(r, "isPrototypeOf") === !1);
}
function Qm(e) {
  return mi(e) ? { ...e } : Array.isArray(e) ? [...e] : e;
}
const pP = /* @__PURE__ */ new Set(["string", "number", "symbol"]);
function gi(e) {
  return e.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
}
function Cn(e, t, r) {
  const i = new e._zod.constr(t ?? e._zod.def);
  return (!t || r?.parent) && (i._zod.parent = e), i;
}
function he(e) {
  const t = e;
  if (!t)
    return {};
  if (typeof t == "string")
    return { error: () => t };
  if (t?.message !== void 0) {
    if (t?.error !== void 0)
      throw new Error("Cannot specify both `message` and `error` params");
    t.error = t.message;
  }
  return delete t.message, typeof t.error == "string" ? { ...t, error: () => t.error } : t;
}
function mP(e) {
  return Object.keys(e).filter((t) => e[t]._zod.optin === "optional" && e[t]._zod.optout === "optional");
}
const gP = {
  safeint: [Number.MIN_SAFE_INTEGER, Number.MAX_SAFE_INTEGER],
  int32: [-2147483648, 2147483647],
  uint32: [0, 4294967295],
  float32: [-34028234663852886e22, 34028234663852886e22],
  float64: [-Number.MAX_VALUE, Number.MAX_VALUE]
};
function _P(e, t) {
  const r = e._zod.def, i = r.checks;
  if (i && i.length > 0)
    throw new Error(".pick() cannot be used on object schemas containing refinements");
  const a = Sn(e._zod.def, {
    get shape() {
      const c = {};
      for (const l in t) {
        if (!(l in r.shape))
          throw new Error(`Unrecognized key: "${l}"`);
        t[l] && (c[l] = r.shape[l]);
      }
      return Hn(this, "shape", c), c;
    },
    checks: []
  });
  return Cn(e, a);
}
function vP(e, t) {
  const r = e._zod.def, i = r.checks;
  if (i && i.length > 0)
    throw new Error(".omit() cannot be used on object schemas containing refinements");
  const a = Sn(e._zod.def, {
    get shape() {
      const c = { ...e._zod.def.shape };
      for (const l in t) {
        if (!(l in r.shape))
          throw new Error(`Unrecognized key: "${l}"`);
        t[l] && delete c[l];
      }
      return Hn(this, "shape", c), c;
    },
    checks: []
  });
  return Cn(e, a);
}
function yP(e, t) {
  if (!mi(t))
    throw new Error("Invalid input to extend: expected a plain object");
  const r = e._zod.def.checks;
  if (r && r.length > 0) {
    const a = e._zod.def.shape;
    for (const c in t)
      if (Object.getOwnPropertyDescriptor(a, c) !== void 0)
        throw new Error("Cannot overwrite keys on object schemas containing refinements. Use `.safeExtend()` instead.");
  }
  const s = Sn(e._zod.def, {
    get shape() {
      const a = { ...e._zod.def.shape, ...t };
      return Hn(this, "shape", a), a;
    }
  });
  return Cn(e, s);
}
function wP(e, t) {
  if (!mi(t))
    throw new Error("Invalid input to safeExtend: expected a plain object");
  const r = Sn(e._zod.def, {
    get shape() {
      const i = { ...e._zod.def.shape, ...t };
      return Hn(this, "shape", i), i;
    }
  });
  return Cn(e, r);
}
function EP(e, t) {
  const r = Sn(e._zod.def, {
    get shape() {
      const i = { ...e._zod.def.shape, ...t._zod.def.shape };
      return Hn(this, "shape", i), i;
    },
    get catchall() {
      return t._zod.def.catchall;
    },
    checks: []
    // delete existing checks
  });
  return Cn(e, r);
}
function IP(e, t, r) {
  const s = t._zod.def.checks;
  if (s && s.length > 0)
    throw new Error(".partial() cannot be used on object schemas containing refinements");
  const c = Sn(t._zod.def, {
    get shape() {
      const l = t._zod.def.shape, d = { ...l };
      if (r)
        for (const m in r) {
          if (!(m in l))
            throw new Error(`Unrecognized key: "${m}"`);
          r[m] && (d[m] = e ? new e({
            type: "optional",
            innerType: l[m]
          }) : l[m]);
        }
      else
        for (const m in l)
          d[m] = e ? new e({
            type: "optional",
            innerType: l[m]
          }) : l[m];
      return Hn(this, "shape", d), d;
    },
    checks: []
  });
  return Cn(t, c);
}
function bP(e, t, r) {
  const i = Sn(t._zod.def, {
    get shape() {
      const s = t._zod.def.shape, a = { ...s };
      if (r)
        for (const c in r) {
          if (!(c in a))
            throw new Error(`Unrecognized key: "${c}"`);
          r[c] && (a[c] = new e({
            type: "nonoptional",
            innerType: s[c]
          }));
        }
      else
        for (const c in s)
          a[c] = new e({
            type: "nonoptional",
            innerType: s[c]
          });
      return Hn(this, "shape", a), a;
    }
  });
  return Cn(t, i);
}
function di(e, t = 0) {
  if (e.aborted === !0)
    return !0;
  for (let r = t; r < e.issues.length; r++)
    if (e.issues[r]?.continue !== !0)
      return !0;
  return !1;
}
function fi(e, t) {
  return t.map((r) => {
    var i;
    return (i = r).path ?? (i.path = []), r.path.unshift(e), r;
  });
}
function Qo(e) {
  return typeof e == "string" ? e : e?.message;
}
function In(e, t, r) {
  const i = { ...e, path: e.path ?? [] };
  if (!e.message) {
    const s = Qo(e.inst?._zod.def?.error?.(e)) ?? Qo(t?.error?.(e)) ?? Qo(r.customError?.(e)) ?? Qo(r.localeError?.(e)) ?? "Invalid input";
    i.message = s;
  }
  return delete i.inst, delete i.continue, t?.reportInput || delete i.input, i;
}
function Xu(e) {
  return Array.isArray(e) ? "array" : typeof e == "string" ? "string" : "unknown";
}
function Xi(...e) {
  const [t, r, i] = e;
  return typeof t == "string" ? {
    message: t,
    code: "custom",
    input: r,
    inst: i
  } : { ...t };
}
const eg = (e, t) => {
  e.name = "$ZodError", Object.defineProperty(e, "_zod", {
    value: e._zod,
    enumerable: !1
  }), Object.defineProperty(e, "issues", {
    value: t,
    enumerable: !1
  }), e.message = JSON.stringify(t, Tu, 2), Object.defineProperty(e, "toString", {
    value: () => e.message,
    enumerable: !1
  });
}, tg = H("$ZodError", eg), rg = H("$ZodError", eg, { Parent: Error });
function SP(e, t = (r) => r.message) {
  const r = {}, i = [];
  for (const s of e.issues)
    s.path.length > 0 ? (r[s.path[0]] = r[s.path[0]] || [], r[s.path[0]].push(t(s))) : i.push(t(s));
  return { formErrors: i, fieldErrors: r };
}
function CP(e, t = (r) => r.message) {
  const r = { _errors: [] }, i = (s) => {
    for (const a of s.issues)
      if (a.code === "invalid_union" && a.errors.length)
        a.errors.map((c) => i({ issues: c }));
      else if (a.code === "invalid_key")
        i({ issues: a.issues });
      else if (a.code === "invalid_element")
        i({ issues: a.issues });
      else if (a.path.length === 0)
        r._errors.push(t(a));
      else {
        let c = r, l = 0;
        for (; l < a.path.length; ) {
          const d = a.path[l];
          l === a.path.length - 1 ? (c[d] = c[d] || { _errors: [] }, c[d]._errors.push(t(a))) : c[d] = c[d] || { _errors: [] }, c = c[d], l++;
        }
      }
  };
  return i(e), r;
}
const Qu = (e) => (t, r, i, s) => {
  const a = i ? Object.assign(i, { async: !1 }) : { async: !1 }, c = t._zod.run({ value: r, issues: [] }, a);
  if (c instanceof Promise)
    throw new pi();
  if (c.issues.length) {
    const l = new (s?.Err ?? e)(c.issues.map((d) => In(d, a, En())));
    throw Xm(l, s?.callee), l;
  }
  return c.value;
}, el = (e) => async (t, r, i, s) => {
  const a = i ? Object.assign(i, { async: !0 }) : { async: !0 };
  let c = t._zod.run({ value: r, issues: [] }, a);
  if (c instanceof Promise && (c = await c), c.issues.length) {
    const l = new (s?.Err ?? e)(c.issues.map((d) => In(d, a, En())));
    throw Xm(l, s?.callee), l;
  }
  return c.value;
}, aa = (e) => (t, r, i) => {
  const s = i ? { ...i, async: !1 } : { async: !1 }, a = t._zod.run({ value: r, issues: [] }, s);
  if (a instanceof Promise)
    throw new pi();
  return a.issues.length ? {
    success: !1,
    error: new (e ?? tg)(a.issues.map((c) => In(c, s, En())))
  } : { success: !0, data: a.value };
}, ng = /* @__PURE__ */ aa(rg), ca = (e) => async (t, r, i) => {
  const s = i ? Object.assign(i, { async: !0 }) : { async: !0 };
  let a = t._zod.run({ value: r, issues: [] }, s);
  return a instanceof Promise && (a = await a), a.issues.length ? {
    success: !1,
    error: new e(a.issues.map((c) => In(c, s, En())))
  } : { success: !0, data: a.value };
}, PP = /* @__PURE__ */ ca(rg), TP = (e) => (t, r, i) => {
  const s = i ? Object.assign(i, { direction: "backward" }) : { direction: "backward" };
  return Qu(e)(t, r, s);
}, AP = (e) => (t, r, i) => Qu(e)(t, r, i), OP = (e) => async (t, r, i) => {
  const s = i ? Object.assign(i, { direction: "backward" }) : { direction: "backward" };
  return el(e)(t, r, s);
}, RP = (e) => async (t, r, i) => el(e)(t, r, i), DP = (e) => (t, r, i) => {
  const s = i ? Object.assign(i, { direction: "backward" }) : { direction: "backward" };
  return aa(e)(t, r, s);
}, xP = (e) => (t, r, i) => aa(e)(t, r, i), NP = (e) => async (t, r, i) => {
  const s = i ? Object.assign(i, { direction: "backward" }) : { direction: "backward" };
  return ca(e)(t, r, s);
}, kP = (e) => async (t, r, i) => ca(e)(t, r, i), $P = /^[cC][^\s-]{8,}$/, MP = /^[0-9a-z]+$/, LP = /^[0-9A-HJKMNP-TV-Za-hjkmnp-tv-z]{26}$/, FP = /^[0-9a-vA-V]{20}$/, UP = /^[A-Za-z0-9]{27}$/, qP = /^[a-zA-Z0-9_-]{21}$/, zP = /^P(?:(\d+W)|(?!.*W)(?=\d|T\d)(\d+Y)?(\d+M)?(\d+D)?(T(?=\d)(\d+H)?(\d+M)?(\d+([.,]\d+)?S)?)?)$/, jP = /^([0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12})$/, mh = (e) => e ? new RegExp(`^([0-9a-fA-F]{8}-[0-9a-fA-F]{4}-${e}[0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12})$`) : /^([0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[1-8][0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12}|00000000-0000-0000-0000-000000000000|ffffffff-ffff-ffff-ffff-ffffffffffff)$/, WP = /^(?!\.)(?!.*\.\.)([A-Za-z0-9_'+\-\.]*)[A-Za-z0-9_+-]@([A-Za-z0-9][A-Za-z0-9\-]*\.)+[A-Za-z]{2,}$/, BP = "^(\\p{Extended_Pictographic}|\\p{Emoji_Component})+$";
function HP() {
  return new RegExp(BP, "u");
}
const VP = /^(?:(?:25[0-5]|2[0-4][0-9]|1[0-9][0-9]|[1-9][0-9]|[0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|1[0-9][0-9]|[1-9][0-9]|[0-9])$/, GP = /^(([0-9a-fA-F]{1,4}:){7}[0-9a-fA-F]{1,4}|([0-9a-fA-F]{1,4}:){1,7}:|([0-9a-fA-F]{1,4}:){1,6}:[0-9a-fA-F]{1,4}|([0-9a-fA-F]{1,4}:){1,5}(:[0-9a-fA-F]{1,4}){1,2}|([0-9a-fA-F]{1,4}:){1,4}(:[0-9a-fA-F]{1,4}){1,3}|([0-9a-fA-F]{1,4}:){1,3}(:[0-9a-fA-F]{1,4}){1,4}|([0-9a-fA-F]{1,4}:){1,2}(:[0-9a-fA-F]{1,4}){1,5}|[0-9a-fA-F]{1,4}:((:[0-9a-fA-F]{1,4}){1,6})|:((:[0-9a-fA-F]{1,4}){1,7}|:))$/, KP = /^((25[0-5]|2[0-4][0-9]|1[0-9][0-9]|[1-9][0-9]|[0-9])\.){3}(25[0-5]|2[0-4][0-9]|1[0-9][0-9]|[1-9][0-9]|[0-9])\/([0-9]|[1-2][0-9]|3[0-2])$/, ZP = /^(([0-9a-fA-F]{1,4}:){7}[0-9a-fA-F]{1,4}|::|([0-9a-fA-F]{1,4})?::([0-9a-fA-F]{1,4}:?){0,6})\/(12[0-8]|1[01][0-9]|[1-9]?[0-9])$/, YP = /^$|^(?:[0-9a-zA-Z+/]{4})*(?:(?:[0-9a-zA-Z+/]{2}==)|(?:[0-9a-zA-Z+/]{3}=))?$/, ig = /^[A-Za-z0-9_-]*$/, JP = /^\+[1-9]\d{6,14}$/, og = "(?:(?:\\d\\d[2468][048]|\\d\\d[13579][26]|\\d\\d0[48]|[02468][048]00|[13579][26]00)-02-29|\\d{4}-(?:(?:0[13578]|1[02])-(?:0[1-9]|[12]\\d|3[01])|(?:0[469]|11)-(?:0[1-9]|[12]\\d|30)|(?:02)-(?:0[1-9]|1\\d|2[0-8])))", XP = /* @__PURE__ */ new RegExp(`^${og}$`);
function sg(e) {
  const t = "(?:[01]\\d|2[0-3]):[0-5]\\d";
  return typeof e.precision == "number" ? e.precision === -1 ? `${t}` : e.precision === 0 ? `${t}:[0-5]\\d` : `${t}:[0-5]\\d\\.\\d{${e.precision}}` : `${t}(?::[0-5]\\d(?:\\.\\d+)?)?`;
}
function QP(e) {
  return new RegExp(`^${sg(e)}$`);
}
function eT(e) {
  const t = sg({ precision: e.precision }), r = ["Z"];
  e.local && r.push(""), e.offset && r.push("([+-](?:[01]\\d|2[0-3]):[0-5]\\d)");
  const i = `${t}(?:${r.join("|")})`;
  return new RegExp(`^${og}T(?:${i})$`);
}
const tT = (e) => {
  const t = e ? `[\\s\\S]{${e?.minimum ?? 0},${e?.maximum ?? ""}}` : "[\\s\\S]*";
  return new RegExp(`^${t}$`);
}, rT = /^-?\d+$/, ag = /^-?\d+(?:\.\d+)?$/, nT = /^(?:true|false)$/i, iT = /^null$/i, oT = /^[^A-Z]*$/, sT = /^[^a-z]*$/, nr = /* @__PURE__ */ H("$ZodCheck", (e, t) => {
  var r;
  e._zod ?? (e._zod = {}), e._zod.def = t, (r = e._zod).onattach ?? (r.onattach = []);
}), cg = {
  number: "number",
  bigint: "bigint",
  object: "date"
}, ug = /* @__PURE__ */ H("$ZodCheckLessThan", (e, t) => {
  nr.init(e, t);
  const r = cg[typeof t.value];
  e._zod.onattach.push((i) => {
    const s = i._zod.bag, a = (t.inclusive ? s.maximum : s.exclusiveMaximum) ?? Number.POSITIVE_INFINITY;
    t.value < a && (t.inclusive ? s.maximum = t.value : s.exclusiveMaximum = t.value);
  }), e._zod.check = (i) => {
    (t.inclusive ? i.value <= t.value : i.value < t.value) || i.issues.push({
      origin: r,
      code: "too_big",
      maximum: typeof t.value == "object" ? t.value.getTime() : t.value,
      input: i.value,
      inclusive: t.inclusive,
      inst: e,
      continue: !t.abort
    });
  };
}), lg = /* @__PURE__ */ H("$ZodCheckGreaterThan", (e, t) => {
  nr.init(e, t);
  const r = cg[typeof t.value];
  e._zod.onattach.push((i) => {
    const s = i._zod.bag, a = (t.inclusive ? s.minimum : s.exclusiveMinimum) ?? Number.NEGATIVE_INFINITY;
    t.value > a && (t.inclusive ? s.minimum = t.value : s.exclusiveMinimum = t.value);
  }), e._zod.check = (i) => {
    (t.inclusive ? i.value >= t.value : i.value > t.value) || i.issues.push({
      origin: r,
      code: "too_small",
      minimum: typeof t.value == "object" ? t.value.getTime() : t.value,
      input: i.value,
      inclusive: t.inclusive,
      inst: e,
      continue: !t.abort
    });
  };
}), aT = /* @__PURE__ */ H("$ZodCheckMultipleOf", (e, t) => {
  nr.init(e, t), e._zod.onattach.push((r) => {
    var i;
    (i = r._zod.bag).multipleOf ?? (i.multipleOf = t.value);
  }), e._zod.check = (r) => {
    if (typeof r.value != typeof t.value)
      throw new Error("Cannot mix number and bigint in multiple_of check.");
    (typeof r.value == "bigint" ? r.value % t.value === BigInt(0) : dP(r.value, t.value) === 0) || r.issues.push({
      origin: typeof r.value,
      code: "not_multiple_of",
      divisor: t.value,
      input: r.value,
      inst: e,
      continue: !t.abort
    });
  };
}), cT = /* @__PURE__ */ H("$ZodCheckNumberFormat", (e, t) => {
  nr.init(e, t), t.format = t.format || "float64";
  const r = t.format?.includes("int"), i = r ? "int" : "number", [s, a] = gP[t.format];
  e._zod.onattach.push((c) => {
    const l = c._zod.bag;
    l.format = t.format, l.minimum = s, l.maximum = a, r && (l.pattern = rT);
  }), e._zod.check = (c) => {
    const l = c.value;
    if (r) {
      if (!Number.isInteger(l)) {
        c.issues.push({
          expected: i,
          format: t.format,
          code: "invalid_type",
          continue: !1,
          input: l,
          inst: e
        });
        return;
      }
      if (!Number.isSafeInteger(l)) {
        l > 0 ? c.issues.push({
          input: l,
          code: "too_big",
          maximum: Number.MAX_SAFE_INTEGER,
          note: "Integers must be within the safe integer range.",
          inst: e,
          origin: i,
          inclusive: !0,
          continue: !t.abort
        }) : c.issues.push({
          input: l,
          code: "too_small",
          minimum: Number.MIN_SAFE_INTEGER,
          note: "Integers must be within the safe integer range.",
          inst: e,
          origin: i,
          inclusive: !0,
          continue: !t.abort
        });
        return;
      }
    }
    l < s && c.issues.push({
      origin: "number",
      input: l,
      code: "too_small",
      minimum: s,
      inclusive: !0,
      inst: e,
      continue: !t.abort
    }), l > a && c.issues.push({
      origin: "number",
      input: l,
      code: "too_big",
      maximum: a,
      inclusive: !0,
      inst: e,
      continue: !t.abort
    });
  };
}), uT = /* @__PURE__ */ H("$ZodCheckMaxLength", (e, t) => {
  var r;
  nr.init(e, t), (r = e._zod.def).when ?? (r.when = (i) => {
    const s = i.value;
    return !Yu(s) && s.length !== void 0;
  }), e._zod.onattach.push((i) => {
    const s = i._zod.bag.maximum ?? Number.POSITIVE_INFINITY;
    t.maximum < s && (i._zod.bag.maximum = t.maximum);
  }), e._zod.check = (i) => {
    const s = i.value;
    if (s.length <= t.maximum)
      return;
    const c = Xu(s);
    i.issues.push({
      origin: c,
      code: "too_big",
      maximum: t.maximum,
      inclusive: !0,
      input: s,
      inst: e,
      continue: !t.abort
    });
  };
}), lT = /* @__PURE__ */ H("$ZodCheckMinLength", (e, t) => {
  var r;
  nr.init(e, t), (r = e._zod.def).when ?? (r.when = (i) => {
    const s = i.value;
    return !Yu(s) && s.length !== void 0;
  }), e._zod.onattach.push((i) => {
    const s = i._zod.bag.minimum ?? Number.NEGATIVE_INFINITY;
    t.minimum > s && (i._zod.bag.minimum = t.minimum);
  }), e._zod.check = (i) => {
    const s = i.value;
    if (s.length >= t.minimum)
      return;
    const c = Xu(s);
    i.issues.push({
      origin: c,
      code: "too_small",
      minimum: t.minimum,
      inclusive: !0,
      input: s,
      inst: e,
      continue: !t.abort
    });
  };
}), dT = /* @__PURE__ */ H("$ZodCheckLengthEquals", (e, t) => {
  var r;
  nr.init(e, t), (r = e._zod.def).when ?? (r.when = (i) => {
    const s = i.value;
    return !Yu(s) && s.length !== void 0;
  }), e._zod.onattach.push((i) => {
    const s = i._zod.bag;
    s.minimum = t.length, s.maximum = t.length, s.length = t.length;
  }), e._zod.check = (i) => {
    const s = i.value, a = s.length;
    if (a === t.length)
      return;
    const c = Xu(s), l = a > t.length;
    i.issues.push({
      origin: c,
      ...l ? { code: "too_big", maximum: t.length } : { code: "too_small", minimum: t.length },
      inclusive: !0,
      exact: !0,
      input: i.value,
      inst: e,
      continue: !t.abort
    });
  };
}), ua = /* @__PURE__ */ H("$ZodCheckStringFormat", (e, t) => {
  var r, i;
  nr.init(e, t), e._zod.onattach.push((s) => {
    const a = s._zod.bag;
    a.format = t.format, t.pattern && (a.patterns ?? (a.patterns = /* @__PURE__ */ new Set()), a.patterns.add(t.pattern));
  }), t.pattern ? (r = e._zod).check ?? (r.check = (s) => {
    t.pattern.lastIndex = 0, !t.pattern.test(s.value) && s.issues.push({
      origin: "string",
      code: "invalid_format",
      format: t.format,
      input: s.value,
      ...t.pattern ? { pattern: t.pattern.toString() } : {},
      inst: e,
      continue: !t.abort
    });
  }) : (i = e._zod).check ?? (i.check = () => {
  });
}), fT = /* @__PURE__ */ H("$ZodCheckRegex", (e, t) => {
  ua.init(e, t), e._zod.check = (r) => {
    t.pattern.lastIndex = 0, !t.pattern.test(r.value) && r.issues.push({
      origin: "string",
      code: "invalid_format",
      format: "regex",
      input: r.value,
      pattern: t.pattern.toString(),
      inst: e,
      continue: !t.abort
    });
  };
}), hT = /* @__PURE__ */ H("$ZodCheckLowerCase", (e, t) => {
  t.pattern ?? (t.pattern = oT), ua.init(e, t);
}), pT = /* @__PURE__ */ H("$ZodCheckUpperCase", (e, t) => {
  t.pattern ?? (t.pattern = sT), ua.init(e, t);
}), mT = /* @__PURE__ */ H("$ZodCheckIncludes", (e, t) => {
  nr.init(e, t);
  const r = gi(t.includes), i = new RegExp(typeof t.position == "number" ? `^.{${t.position}}${r}` : r);
  t.pattern = i, e._zod.onattach.push((s) => {
    const a = s._zod.bag;
    a.patterns ?? (a.patterns = /* @__PURE__ */ new Set()), a.patterns.add(i);
  }), e._zod.check = (s) => {
    s.value.includes(t.includes, t.position) || s.issues.push({
      origin: "string",
      code: "invalid_format",
      format: "includes",
      includes: t.includes,
      input: s.value,
      inst: e,
      continue: !t.abort
    });
  };
}), gT = /* @__PURE__ */ H("$ZodCheckStartsWith", (e, t) => {
  nr.init(e, t);
  const r = new RegExp(`^${gi(t.prefix)}.*`);
  t.pattern ?? (t.pattern = r), e._zod.onattach.push((i) => {
    const s = i._zod.bag;
    s.patterns ?? (s.patterns = /* @__PURE__ */ new Set()), s.patterns.add(r);
  }), e._zod.check = (i) => {
    i.value.startsWith(t.prefix) || i.issues.push({
      origin: "string",
      code: "invalid_format",
      format: "starts_with",
      prefix: t.prefix,
      input: i.value,
      inst: e,
      continue: !t.abort
    });
  };
}), _T = /* @__PURE__ */ H("$ZodCheckEndsWith", (e, t) => {
  nr.init(e, t);
  const r = new RegExp(`.*${gi(t.suffix)}$`);
  t.pattern ?? (t.pattern = r), e._zod.onattach.push((i) => {
    const s = i._zod.bag;
    s.patterns ?? (s.patterns = /* @__PURE__ */ new Set()), s.patterns.add(r);
  }), e._zod.check = (i) => {
    i.value.endsWith(t.suffix) || i.issues.push({
      origin: "string",
      code: "invalid_format",
      format: "ends_with",
      suffix: t.suffix,
      input: i.value,
      inst: e,
      continue: !t.abort
    });
  };
}), vT = /* @__PURE__ */ H("$ZodCheckOverwrite", (e, t) => {
  nr.init(e, t), e._zod.check = (r) => {
    r.value = t.tx(r.value);
  };
});
class yT {
  constructor(t = []) {
    this.content = [], this.indent = 0, this && (this.args = t);
  }
  indented(t) {
    this.indent += 1, t(this), this.indent -= 1;
  }
  write(t) {
    if (typeof t == "function") {
      t(this, { execution: "sync" }), t(this, { execution: "async" });
      return;
    }
    const i = t.split(`
`).filter((c) => c), s = Math.min(...i.map((c) => c.length - c.trimStart().length)), a = i.map((c) => c.slice(s)).map((c) => " ".repeat(this.indent * 2) + c);
    for (const c of a)
      this.content.push(c);
  }
  compile() {
    const t = Function, r = this?.args, s = [...(this?.content ?? [""]).map((a) => `  ${a}`)];
    return new t(...r, s.join(`
`));
  }
}
const wT = {
  major: 4,
  minor: 3,
  patch: 6
}, st = /* @__PURE__ */ H("$ZodType", (e, t) => {
  var r;
  e ?? (e = {}), e._zod.def = t, e._zod.bag = e._zod.bag || {}, e._zod.version = wT;
  const i = [...e._zod.def.checks ?? []];
  e._zod.traits.has("$ZodCheck") && i.unshift(e);
  for (const s of i)
    for (const a of s._zod.onattach)
      a(e);
  if (i.length === 0)
    (r = e._zod).deferred ?? (r.deferred = []), e._zod.deferred?.push(() => {
      e._zod.run = e._zod.parse;
    });
  else {
    const s = (c, l, d) => {
      let m = di(c), h;
      for (const y of l) {
        if (y._zod.def.when) {
          if (!y._zod.def.when(c))
            continue;
        } else if (m)
          continue;
        const g = c.issues.length, v = y._zod.check(c);
        if (v instanceof Promise && d?.async === !1)
          throw new pi();
        if (h || v instanceof Promise)
          h = (h ?? Promise.resolve()).then(async () => {
            await v, c.issues.length !== g && (m || (m = di(c, g)));
          });
        else {
          if (c.issues.length === g)
            continue;
          m || (m = di(c, g));
        }
      }
      return h ? h.then(() => c) : c;
    }, a = (c, l, d) => {
      if (di(c))
        return c.aborted = !0, c;
      const m = s(l, i, d);
      if (m instanceof Promise) {
        if (d.async === !1)
          throw new pi();
        return m.then((h) => e._zod.parse(h, d));
      }
      return e._zod.parse(m, d);
    };
    e._zod.run = (c, l) => {
      if (l.skipChecks)
        return e._zod.parse(c, l);
      if (l.direction === "backward") {
        const m = e._zod.parse({ value: c.value, issues: [] }, { ...l, skipChecks: !0 });
        return m instanceof Promise ? m.then((h) => a(h, c, l)) : a(m, c, l);
      }
      const d = e._zod.parse(c, l);
      if (d instanceof Promise) {
        if (l.async === !1)
          throw new pi();
        return d.then((m) => s(m, i, l));
      }
      return s(d, i, l);
    };
  }
  We(e, "~standard", () => ({
    validate: (s) => {
      try {
        const a = ng(e, s);
        return a.success ? { value: a.data } : { issues: a.error?.issues };
      } catch {
        return PP(e, s).then((c) => c.success ? { value: c.data } : { issues: c.error?.issues });
      }
    },
    vendor: "zod",
    version: 1
  }));
}), tl = /* @__PURE__ */ H("$ZodString", (e, t) => {
  st.init(e, t), e._zod.pattern = [...e?._zod.bag?.patterns ?? []].pop() ?? tT(e._zod.bag), e._zod.parse = (r, i) => {
    if (t.coerce)
      try {
        r.value = String(r.value);
      } catch {
      }
    return typeof r.value == "string" || r.issues.push({
      expected: "string",
      code: "invalid_type",
      input: r.value,
      inst: e
    }), r;
  };
}), lt = /* @__PURE__ */ H("$ZodStringFormat", (e, t) => {
  ua.init(e, t), tl.init(e, t);
}), ET = /* @__PURE__ */ H("$ZodGUID", (e, t) => {
  t.pattern ?? (t.pattern = jP), lt.init(e, t);
}), IT = /* @__PURE__ */ H("$ZodUUID", (e, t) => {
  if (t.version) {
    const i = {
      v1: 1,
      v2: 2,
      v3: 3,
      v4: 4,
      v5: 5,
      v6: 6,
      v7: 7,
      v8: 8
    }[t.version];
    if (i === void 0)
      throw new Error(`Invalid UUID version: "${t.version}"`);
    t.pattern ?? (t.pattern = mh(i));
  } else
    t.pattern ?? (t.pattern = mh());
  lt.init(e, t);
}), bT = /* @__PURE__ */ H("$ZodEmail", (e, t) => {
  t.pattern ?? (t.pattern = WP), lt.init(e, t);
}), ST = /* @__PURE__ */ H("$ZodURL", (e, t) => {
  lt.init(e, t), e._zod.check = (r) => {
    try {
      const i = r.value.trim(), s = new URL(i);
      t.hostname && (t.hostname.lastIndex = 0, t.hostname.test(s.hostname) || r.issues.push({
        code: "invalid_format",
        format: "url",
        note: "Invalid hostname",
        pattern: t.hostname.source,
        input: r.value,
        inst: e,
        continue: !t.abort
      })), t.protocol && (t.protocol.lastIndex = 0, t.protocol.test(s.protocol.endsWith(":") ? s.protocol.slice(0, -1) : s.protocol) || r.issues.push({
        code: "invalid_format",
        format: "url",
        note: "Invalid protocol",
        pattern: t.protocol.source,
        input: r.value,
        inst: e,
        continue: !t.abort
      })), t.normalize ? r.value = s.href : r.value = i;
      return;
    } catch {
      r.issues.push({
        code: "invalid_format",
        format: "url",
        input: r.value,
        inst: e,
        continue: !t.abort
      });
    }
  };
}), CT = /* @__PURE__ */ H("$ZodEmoji", (e, t) => {
  t.pattern ?? (t.pattern = HP()), lt.init(e, t);
}), PT = /* @__PURE__ */ H("$ZodNanoID", (e, t) => {
  t.pattern ?? (t.pattern = qP), lt.init(e, t);
}), TT = /* @__PURE__ */ H("$ZodCUID", (e, t) => {
  t.pattern ?? (t.pattern = $P), lt.init(e, t);
}), AT = /* @__PURE__ */ H("$ZodCUID2", (e, t) => {
  t.pattern ?? (t.pattern = MP), lt.init(e, t);
}), OT = /* @__PURE__ */ H("$ZodULID", (e, t) => {
  t.pattern ?? (t.pattern = LP), lt.init(e, t);
}), RT = /* @__PURE__ */ H("$ZodXID", (e, t) => {
  t.pattern ?? (t.pattern = FP), lt.init(e, t);
}), DT = /* @__PURE__ */ H("$ZodKSUID", (e, t) => {
  t.pattern ?? (t.pattern = UP), lt.init(e, t);
}), xT = /* @__PURE__ */ H("$ZodISODateTime", (e, t) => {
  t.pattern ?? (t.pattern = eT(t)), lt.init(e, t);
}), NT = /* @__PURE__ */ H("$ZodISODate", (e, t) => {
  t.pattern ?? (t.pattern = XP), lt.init(e, t);
}), kT = /* @__PURE__ */ H("$ZodISOTime", (e, t) => {
  t.pattern ?? (t.pattern = QP(t)), lt.init(e, t);
}), $T = /* @__PURE__ */ H("$ZodISODuration", (e, t) => {
  t.pattern ?? (t.pattern = zP), lt.init(e, t);
}), MT = /* @__PURE__ */ H("$ZodIPv4", (e, t) => {
  t.pattern ?? (t.pattern = VP), lt.init(e, t), e._zod.bag.format = "ipv4";
}), LT = /* @__PURE__ */ H("$ZodIPv6", (e, t) => {
  t.pattern ?? (t.pattern = GP), lt.init(e, t), e._zod.bag.format = "ipv6", e._zod.check = (r) => {
    try {
      new URL(`http://[${r.value}]`);
    } catch {
      r.issues.push({
        code: "invalid_format",
        format: "ipv6",
        input: r.value,
        inst: e,
        continue: !t.abort
      });
    }
  };
}), FT = /* @__PURE__ */ H("$ZodCIDRv4", (e, t) => {
  t.pattern ?? (t.pattern = KP), lt.init(e, t);
}), UT = /* @__PURE__ */ H("$ZodCIDRv6", (e, t) => {
  t.pattern ?? (t.pattern = ZP), lt.init(e, t), e._zod.check = (r) => {
    const i = r.value.split("/");
    try {
      if (i.length !== 2)
        throw new Error();
      const [s, a] = i;
      if (!a)
        throw new Error();
      const c = Number(a);
      if (`${c}` !== a)
        throw new Error();
      if (c < 0 || c > 128)
        throw new Error();
      new URL(`http://[${s}]`);
    } catch {
      r.issues.push({
        code: "invalid_format",
        format: "cidrv6",
        input: r.value,
        inst: e,
        continue: !t.abort
      });
    }
  };
});
function dg(e) {
  if (e === "")
    return !0;
  if (e.length % 4 !== 0)
    return !1;
  try {
    return atob(e), !0;
  } catch {
    return !1;
  }
}
const qT = /* @__PURE__ */ H("$ZodBase64", (e, t) => {
  t.pattern ?? (t.pattern = YP), lt.init(e, t), e._zod.bag.contentEncoding = "base64", e._zod.check = (r) => {
    dg(r.value) || r.issues.push({
      code: "invalid_format",
      format: "base64",
      input: r.value,
      inst: e,
      continue: !t.abort
    });
  };
});
function zT(e) {
  if (!ig.test(e))
    return !1;
  const t = e.replace(/[-_]/g, (i) => i === "-" ? "+" : "/"), r = t.padEnd(Math.ceil(t.length / 4) * 4, "=");
  return dg(r);
}
const jT = /* @__PURE__ */ H("$ZodBase64URL", (e, t) => {
  t.pattern ?? (t.pattern = ig), lt.init(e, t), e._zod.bag.contentEncoding = "base64url", e._zod.check = (r) => {
    zT(r.value) || r.issues.push({
      code: "invalid_format",
      format: "base64url",
      input: r.value,
      inst: e,
      continue: !t.abort
    });
  };
}), WT = /* @__PURE__ */ H("$ZodE164", (e, t) => {
  t.pattern ?? (t.pattern = JP), lt.init(e, t);
});
function BT(e, t = null) {
  try {
    const r = e.split(".");
    if (r.length !== 3)
      return !1;
    const [i] = r;
    if (!i)
      return !1;
    const s = JSON.parse(atob(i));
    return !("typ" in s && s?.typ !== "JWT" || !s.alg || t && (!("alg" in s) || s.alg !== t));
  } catch {
    return !1;
  }
}
const HT = /* @__PURE__ */ H("$ZodJWT", (e, t) => {
  lt.init(e, t), e._zod.check = (r) => {
    BT(r.value, t.alg) || r.issues.push({
      code: "invalid_format",
      format: "jwt",
      input: r.value,
      inst: e,
      continue: !t.abort
    });
  };
}), fg = /* @__PURE__ */ H("$ZodNumber", (e, t) => {
  st.init(e, t), e._zod.pattern = e._zod.bag.pattern ?? ag, e._zod.parse = (r, i) => {
    if (t.coerce)
      try {
        r.value = Number(r.value);
      } catch {
      }
    const s = r.value;
    if (typeof s == "number" && !Number.isNaN(s) && Number.isFinite(s))
      return r;
    const a = typeof s == "number" ? Number.isNaN(s) ? "NaN" : Number.isFinite(s) ? void 0 : "Infinity" : void 0;
    return r.issues.push({
      expected: "number",
      code: "invalid_type",
      input: s,
      inst: e,
      ...a ? { received: a } : {}
    }), r;
  };
}), VT = /* @__PURE__ */ H("$ZodNumberFormat", (e, t) => {
  cT.init(e, t), fg.init(e, t);
}), GT = /* @__PURE__ */ H("$ZodBoolean", (e, t) => {
  st.init(e, t), e._zod.pattern = nT, e._zod.parse = (r, i) => {
    if (t.coerce)
      try {
        r.value = !!r.value;
      } catch {
      }
    const s = r.value;
    return typeof s == "boolean" || r.issues.push({
      expected: "boolean",
      code: "invalid_type",
      input: s,
      inst: e
    }), r;
  };
}), KT = /* @__PURE__ */ H("$ZodNull", (e, t) => {
  st.init(e, t), e._zod.pattern = iT, e._zod.values = /* @__PURE__ */ new Set([null]), e._zod.parse = (r, i) => {
    const s = r.value;
    return s === null || r.issues.push({
      expected: "null",
      code: "invalid_type",
      input: s,
      inst: e
    }), r;
  };
}), ZT = /* @__PURE__ */ H("$ZodAny", (e, t) => {
  st.init(e, t), e._zod.parse = (r) => r;
}), YT = /* @__PURE__ */ H("$ZodUnknown", (e, t) => {
  st.init(e, t), e._zod.parse = (r) => r;
}), JT = /* @__PURE__ */ H("$ZodNever", (e, t) => {
  st.init(e, t), e._zod.parse = (r, i) => (r.issues.push({
    expected: "never",
    code: "invalid_type",
    input: r.value,
    inst: e
  }), r);
});
function gh(e, t, r) {
  e.issues.length && t.issues.push(...fi(r, e.issues)), t.value[r] = e.value;
}
const XT = /* @__PURE__ */ H("$ZodArray", (e, t) => {
  st.init(e, t), e._zod.parse = (r, i) => {
    const s = r.value;
    if (!Array.isArray(s))
      return r.issues.push({
        expected: "array",
        code: "invalid_type",
        input: s,
        inst: e
      }), r;
    r.value = Array(s.length);
    const a = [];
    for (let c = 0; c < s.length; c++) {
      const l = s[c], d = t.element._zod.run({
        value: l,
        issues: []
      }, i);
      d instanceof Promise ? a.push(d.then((m) => gh(m, r, c))) : gh(d, r, c);
    }
    return a.length ? Promise.all(a).then(() => r) : r;
  };
});
function Ks(e, t, r, i, s) {
  if (e.issues.length) {
    if (s && !(r in i))
      return;
    t.issues.push(...fi(r, e.issues));
  }
  e.value === void 0 ? r in i && (t.value[r] = void 0) : t.value[r] = e.value;
}
function hg(e) {
  const t = Object.keys(e.shape);
  for (const i of t)
    if (!e.shape?.[i]?._zod?.traits?.has("$ZodType"))
      throw new Error(`Invalid element at key "${i}": expected a Zod schema`);
  const r = mP(e.shape);
  return {
    ...e,
    keys: t,
    keySet: new Set(t),
    numKeys: t.length,
    optionalKeys: new Set(r)
  };
}
function pg(e, t, r, i, s, a) {
  const c = [], l = s.keySet, d = s.catchall._zod, m = d.def.type, h = d.optout === "optional";
  for (const y in t) {
    if (l.has(y))
      continue;
    if (m === "never") {
      c.push(y);
      continue;
    }
    const g = d.run({ value: t[y], issues: [] }, i);
    g instanceof Promise ? e.push(g.then((v) => Ks(v, r, y, t, h))) : Ks(g, r, y, t, h);
  }
  return c.length && r.issues.push({
    code: "unrecognized_keys",
    keys: c,
    input: t,
    inst: a
  }), e.length ? Promise.all(e).then(() => r) : r;
}
const QT = /* @__PURE__ */ H("$ZodObject", (e, t) => {
  if (st.init(e, t), !Object.getOwnPropertyDescriptor(t, "shape")?.get) {
    const l = t.shape;
    Object.defineProperty(t, "shape", {
      get: () => {
        const d = { ...l };
        return Object.defineProperty(t, "shape", {
          value: d
        }), d;
      }
    });
  }
  const i = sa(() => hg(t));
  We(e._zod, "propValues", () => {
    const l = t.shape, d = {};
    for (const m in l) {
      const h = l[m]._zod;
      if (h.values) {
        d[m] ?? (d[m] = /* @__PURE__ */ new Set());
        for (const y of h.values)
          d[m].add(y);
      }
    }
    return d;
  });
  const s = Ji, a = t.catchall;
  let c;
  e._zod.parse = (l, d) => {
    c ?? (c = i.value);
    const m = l.value;
    if (!s(m))
      return l.issues.push({
        expected: "object",
        code: "invalid_type",
        input: m,
        inst: e
      }), l;
    l.value = {};
    const h = [], y = c.shape;
    for (const g of c.keys) {
      const v = y[g], C = v._zod.optout === "optional", P = v._zod.run({ value: m[g], issues: [] }, d);
      P instanceof Promise ? h.push(P.then((S) => Ks(S, l, g, m, C))) : Ks(P, l, g, m, C);
    }
    return a ? pg(h, m, l, d, i.value, e) : h.length ? Promise.all(h).then(() => l) : l;
  };
}), eA = /* @__PURE__ */ H("$ZodObjectJIT", (e, t) => {
  QT.init(e, t);
  const r = e._zod.parse, i = sa(() => hg(t)), s = (g) => {
    const v = new yT(["shape", "payload", "ctx"]), C = i.value, P = (_) => {
      const b = ph(_);
      return `shape[${b}]._zod.run({ value: input[${b}], issues: [] }, ctx)`;
    };
    v.write("const input = payload.value;");
    const S = /* @__PURE__ */ Object.create(null);
    let w = 0;
    for (const _ of C.keys)
      S[_] = `key_${w++}`;
    v.write("const newResult = {};");
    for (const _ of C.keys) {
      const b = S[_], E = ph(_), R = g[_]?._zod?.optout === "optional";
      v.write(`const ${b} = ${P(_)};`), R ? v.write(`
        if (${b}.issues.length) {
          if (${E} in input) {
            payload.issues = payload.issues.concat(${b}.issues.map(iss => ({
              ...iss,
              path: iss.path ? [${E}, ...iss.path] : [${E}]
            })));
          }
        }
        
        if (${b}.value === undefined) {
          if (${E} in input) {
            newResult[${E}] = undefined;
          }
        } else {
          newResult[${E}] = ${b}.value;
        }
        
      `) : v.write(`
        if (${b}.issues.length) {
          payload.issues = payload.issues.concat(${b}.issues.map(iss => ({
            ...iss,
            path: iss.path ? [${E}, ...iss.path] : [${E}]
          })));
        }
        
        if (${b}.value === undefined) {
          if (${E} in input) {
            newResult[${E}] = undefined;
          }
        } else {
          newResult[${E}] = ${b}.value;
        }
        
      `);
    }
    v.write("payload.value = newResult;"), v.write("return payload;");
    const f = v.compile();
    return (_, b) => f(g, _, b);
  };
  let a;
  const c = Ji, l = !Ym.jitless, m = l && hP.value, h = t.catchall;
  let y;
  e._zod.parse = (g, v) => {
    y ?? (y = i.value);
    const C = g.value;
    return c(C) ? l && m && v?.async === !1 && v.jitless !== !0 ? (a || (a = s(t.shape)), g = a(g, v), h ? pg([], C, g, v, y, e) : g) : r(g, v) : (g.issues.push({
      expected: "object",
      code: "invalid_type",
      input: C,
      inst: e
    }), g);
  };
});
function _h(e, t, r, i) {
  for (const a of e)
    if (a.issues.length === 0)
      return t.value = a.value, t;
  const s = e.filter((a) => !di(a));
  return s.length === 1 ? (t.value = s[0].value, s[0]) : (t.issues.push({
    code: "invalid_union",
    input: t.value,
    inst: r,
    errors: e.map((a) => a.issues.map((c) => In(c, i, En())))
  }), t);
}
const mg = /* @__PURE__ */ H("$ZodUnion", (e, t) => {
  st.init(e, t), We(e._zod, "optin", () => t.options.some((s) => s._zod.optin === "optional") ? "optional" : void 0), We(e._zod, "optout", () => t.options.some((s) => s._zod.optout === "optional") ? "optional" : void 0), We(e._zod, "values", () => {
    if (t.options.every((s) => s._zod.values))
      return new Set(t.options.flatMap((s) => Array.from(s._zod.values)));
  }), We(e._zod, "pattern", () => {
    if (t.options.every((s) => s._zod.pattern)) {
      const s = t.options.map((a) => a._zod.pattern);
      return new RegExp(`^(${s.map((a) => Ju(a.source)).join("|")})$`);
    }
  });
  const r = t.options.length === 1, i = t.options[0]._zod.run;
  e._zod.parse = (s, a) => {
    if (r)
      return i(s, a);
    let c = !1;
    const l = [];
    for (const d of t.options) {
      const m = d._zod.run({
        value: s.value,
        issues: []
      }, a);
      if (m instanceof Promise)
        l.push(m), c = !0;
      else {
        if (m.issues.length === 0)
          return m;
        l.push(m);
      }
    }
    return c ? Promise.all(l).then((d) => _h(d, s, e, a)) : _h(l, s, e, a);
  };
}), tA = /* @__PURE__ */ H("$ZodDiscriminatedUnion", (e, t) => {
  t.inclusive = !1, mg.init(e, t);
  const r = e._zod.parse;
  We(e._zod, "propValues", () => {
    const s = {};
    for (const a of t.options) {
      const c = a._zod.propValues;
      if (!c || Object.keys(c).length === 0)
        throw new Error(`Invalid discriminated union option at index "${t.options.indexOf(a)}"`);
      for (const [l, d] of Object.entries(c)) {
        s[l] || (s[l] = /* @__PURE__ */ new Set());
        for (const m of d)
          s[l].add(m);
      }
    }
    return s;
  });
  const i = sa(() => {
    const s = t.options, a = /* @__PURE__ */ new Map();
    for (const c of s) {
      const l = c._zod.propValues?.[t.discriminator];
      if (!l || l.size === 0)
        throw new Error(`Invalid discriminated union option at index "${t.options.indexOf(c)}"`);
      for (const d of l) {
        if (a.has(d))
          throw new Error(`Duplicate discriminator value "${String(d)}"`);
        a.set(d, c);
      }
    }
    return a;
  });
  e._zod.parse = (s, a) => {
    const c = s.value;
    if (!Ji(c))
      return s.issues.push({
        code: "invalid_type",
        expected: "object",
        input: c,
        inst: e
      }), s;
    const l = i.value.get(c?.[t.discriminator]);
    return l ? l._zod.run(s, a) : t.unionFallback ? r(s, a) : (s.issues.push({
      code: "invalid_union",
      errors: [],
      note: "No matching discriminator",
      discriminator: t.discriminator,
      input: c,
      path: [t.discriminator],
      inst: e
    }), s);
  };
}), rA = /* @__PURE__ */ H("$ZodIntersection", (e, t) => {
  st.init(e, t), e._zod.parse = (r, i) => {
    const s = r.value, a = t.left._zod.run({ value: s, issues: [] }, i), c = t.right._zod.run({ value: s, issues: [] }, i);
    return a instanceof Promise || c instanceof Promise ? Promise.all([a, c]).then(([d, m]) => vh(r, d, m)) : vh(r, a, c);
  };
});
function Au(e, t) {
  if (e === t)
    return { valid: !0, data: e };
  if (e instanceof Date && t instanceof Date && +e == +t)
    return { valid: !0, data: e };
  if (mi(e) && mi(t)) {
    const r = Object.keys(t), i = Object.keys(e).filter((a) => r.indexOf(a) !== -1), s = { ...e, ...t };
    for (const a of i) {
      const c = Au(e[a], t[a]);
      if (!c.valid)
        return {
          valid: !1,
          mergeErrorPath: [a, ...c.mergeErrorPath]
        };
      s[a] = c.data;
    }
    return { valid: !0, data: s };
  }
  if (Array.isArray(e) && Array.isArray(t)) {
    if (e.length !== t.length)
      return { valid: !1, mergeErrorPath: [] };
    const r = [];
    for (let i = 0; i < e.length; i++) {
      const s = e[i], a = t[i], c = Au(s, a);
      if (!c.valid)
        return {
          valid: !1,
          mergeErrorPath: [i, ...c.mergeErrorPath]
        };
      r.push(c.data);
    }
    return { valid: !0, data: r };
  }
  return { valid: !1, mergeErrorPath: [] };
}
function vh(e, t, r) {
  const i = /* @__PURE__ */ new Map();
  let s;
  for (const l of t.issues)
    if (l.code === "unrecognized_keys") {
      s ?? (s = l);
      for (const d of l.keys)
        i.has(d) || i.set(d, {}), i.get(d).l = !0;
    } else
      e.issues.push(l);
  for (const l of r.issues)
    if (l.code === "unrecognized_keys")
      for (const d of l.keys)
        i.has(d) || i.set(d, {}), i.get(d).r = !0;
    else
      e.issues.push(l);
  const a = [...i].filter(([, l]) => l.l && l.r).map(([l]) => l);
  if (a.length && s && e.issues.push({ ...s, keys: a }), di(e))
    return e;
  const c = Au(t.value, r.value);
  if (!c.valid)
    throw new Error(`Unmergable intersection. Error path: ${JSON.stringify(c.mergeErrorPath)}`);
  return e.value = c.data, e;
}
const nA = /* @__PURE__ */ H("$ZodRecord", (e, t) => {
  st.init(e, t), e._zod.parse = (r, i) => {
    const s = r.value;
    if (!mi(s))
      return r.issues.push({
        expected: "record",
        code: "invalid_type",
        input: s,
        inst: e
      }), r;
    const a = [], c = t.keyType._zod.values;
    if (c) {
      r.value = {};
      const l = /* @__PURE__ */ new Set();
      for (const m of c)
        if (typeof m == "string" || typeof m == "number" || typeof m == "symbol") {
          l.add(typeof m == "number" ? m.toString() : m);
          const h = t.valueType._zod.run({ value: s[m], issues: [] }, i);
          h instanceof Promise ? a.push(h.then((y) => {
            y.issues.length && r.issues.push(...fi(m, y.issues)), r.value[m] = y.value;
          })) : (h.issues.length && r.issues.push(...fi(m, h.issues)), r.value[m] = h.value);
        }
      let d;
      for (const m in s)
        l.has(m) || (d = d ?? [], d.push(m));
      d && d.length > 0 && r.issues.push({
        code: "unrecognized_keys",
        input: s,
        inst: e,
        keys: d
      });
    } else {
      r.value = {};
      for (const l of Reflect.ownKeys(s)) {
        if (l === "__proto__")
          continue;
        let d = t.keyType._zod.run({ value: l, issues: [] }, i);
        if (d instanceof Promise)
          throw new Error("Async schemas not supported in object keys currently");
        if (typeof l == "string" && ag.test(l) && d.issues.length) {
          const y = t.keyType._zod.run({ value: Number(l), issues: [] }, i);
          if (y instanceof Promise)
            throw new Error("Async schemas not supported in object keys currently");
          y.issues.length === 0 && (d = y);
        }
        if (d.issues.length) {
          t.mode === "loose" ? r.value[l] = s[l] : r.issues.push({
            code: "invalid_key",
            origin: "record",
            issues: d.issues.map((y) => In(y, i, En())),
            input: l,
            path: [l],
            inst: e
          });
          continue;
        }
        const h = t.valueType._zod.run({ value: s[l], issues: [] }, i);
        h instanceof Promise ? a.push(h.then((y) => {
          y.issues.length && r.issues.push(...fi(l, y.issues)), r.value[d.value] = y.value;
        })) : (h.issues.length && r.issues.push(...fi(l, h.issues)), r.value[d.value] = h.value);
      }
    }
    return a.length ? Promise.all(a).then(() => r) : r;
  };
}), iA = /* @__PURE__ */ H("$ZodEnum", (e, t) => {
  st.init(e, t);
  const r = Jm(t.entries), i = new Set(r);
  e._zod.values = i, e._zod.pattern = new RegExp(`^(${r.filter((s) => pP.has(typeof s)).map((s) => typeof s == "string" ? gi(s) : s.toString()).join("|")})$`), e._zod.parse = (s, a) => {
    const c = s.value;
    return i.has(c) || s.issues.push({
      code: "invalid_value",
      values: r,
      input: c,
      inst: e
    }), s;
  };
}), oA = /* @__PURE__ */ H("$ZodLiteral", (e, t) => {
  if (st.init(e, t), t.values.length === 0)
    throw new Error("Cannot create literal schema with no valid values");
  const r = new Set(t.values);
  e._zod.values = r, e._zod.pattern = new RegExp(`^(${t.values.map((i) => typeof i == "string" ? gi(i) : i ? gi(i.toString()) : String(i)).join("|")})$`), e._zod.parse = (i, s) => {
    const a = i.value;
    return r.has(a) || i.issues.push({
      code: "invalid_value",
      values: t.values,
      input: a,
      inst: e
    }), i;
  };
}), sA = /* @__PURE__ */ H("$ZodTransform", (e, t) => {
  st.init(e, t), e._zod.parse = (r, i) => {
    if (i.direction === "backward")
      throw new Zm(e.constructor.name);
    const s = t.transform(r.value, r);
    if (i.async)
      return (s instanceof Promise ? s : Promise.resolve(s)).then((c) => (r.value = c, r));
    if (s instanceof Promise)
      throw new pi();
    return r.value = s, r;
  };
});
function yh(e, t) {
  return e.issues.length && t === void 0 ? { issues: [], value: void 0 } : e;
}
const gg = /* @__PURE__ */ H("$ZodOptional", (e, t) => {
  st.init(e, t), e._zod.optin = "optional", e._zod.optout = "optional", We(e._zod, "values", () => t.innerType._zod.values ? /* @__PURE__ */ new Set([...t.innerType._zod.values, void 0]) : void 0), We(e._zod, "pattern", () => {
    const r = t.innerType._zod.pattern;
    return r ? new RegExp(`^(${Ju(r.source)})?$`) : void 0;
  }), e._zod.parse = (r, i) => {
    if (t.innerType._zod.optin === "optional") {
      const s = t.innerType._zod.run(r, i);
      return s instanceof Promise ? s.then((a) => yh(a, r.value)) : yh(s, r.value);
    }
    return r.value === void 0 ? r : t.innerType._zod.run(r, i);
  };
}), aA = /* @__PURE__ */ H("$ZodExactOptional", (e, t) => {
  gg.init(e, t), We(e._zod, "values", () => t.innerType._zod.values), We(e._zod, "pattern", () => t.innerType._zod.pattern), e._zod.parse = (r, i) => t.innerType._zod.run(r, i);
}), cA = /* @__PURE__ */ H("$ZodNullable", (e, t) => {
  st.init(e, t), We(e._zod, "optin", () => t.innerType._zod.optin), We(e._zod, "optout", () => t.innerType._zod.optout), We(e._zod, "pattern", () => {
    const r = t.innerType._zod.pattern;
    return r ? new RegExp(`^(${Ju(r.source)}|null)$`) : void 0;
  }), We(e._zod, "values", () => t.innerType._zod.values ? /* @__PURE__ */ new Set([...t.innerType._zod.values, null]) : void 0), e._zod.parse = (r, i) => r.value === null ? r : t.innerType._zod.run(r, i);
}), uA = /* @__PURE__ */ H("$ZodDefault", (e, t) => {
  st.init(e, t), e._zod.optin = "optional", We(e._zod, "values", () => t.innerType._zod.values), e._zod.parse = (r, i) => {
    if (i.direction === "backward")
      return t.innerType._zod.run(r, i);
    if (r.value === void 0)
      return r.value = t.defaultValue, r;
    const s = t.innerType._zod.run(r, i);
    return s instanceof Promise ? s.then((a) => wh(a, t)) : wh(s, t);
  };
});
function wh(e, t) {
  return e.value === void 0 && (e.value = t.defaultValue), e;
}
const lA = /* @__PURE__ */ H("$ZodPrefault", (e, t) => {
  st.init(e, t), e._zod.optin = "optional", We(e._zod, "values", () => t.innerType._zod.values), e._zod.parse = (r, i) => (i.direction === "backward" || r.value === void 0 && (r.value = t.defaultValue), t.innerType._zod.run(r, i));
}), dA = /* @__PURE__ */ H("$ZodNonOptional", (e, t) => {
  st.init(e, t), We(e._zod, "values", () => {
    const r = t.innerType._zod.values;
    return r ? new Set([...r].filter((i) => i !== void 0)) : void 0;
  }), e._zod.parse = (r, i) => {
    const s = t.innerType._zod.run(r, i);
    return s instanceof Promise ? s.then((a) => Eh(a, e)) : Eh(s, e);
  };
});
function Eh(e, t) {
  return !e.issues.length && e.value === void 0 && e.issues.push({
    code: "invalid_type",
    expected: "nonoptional",
    input: e.value,
    inst: t
  }), e;
}
const fA = /* @__PURE__ */ H("$ZodCatch", (e, t) => {
  st.init(e, t), We(e._zod, "optin", () => t.innerType._zod.optin), We(e._zod, "optout", () => t.innerType._zod.optout), We(e._zod, "values", () => t.innerType._zod.values), e._zod.parse = (r, i) => {
    if (i.direction === "backward")
      return t.innerType._zod.run(r, i);
    const s = t.innerType._zod.run(r, i);
    return s instanceof Promise ? s.then((a) => (r.value = a.value, a.issues.length && (r.value = t.catchValue({
      ...r,
      error: {
        issues: a.issues.map((c) => In(c, i, En()))
      },
      input: r.value
    }), r.issues = []), r)) : (r.value = s.value, s.issues.length && (r.value = t.catchValue({
      ...r,
      error: {
        issues: s.issues.map((a) => In(a, i, En()))
      },
      input: r.value
    }), r.issues = []), r);
  };
}), hA = /* @__PURE__ */ H("$ZodPipe", (e, t) => {
  st.init(e, t), We(e._zod, "values", () => t.in._zod.values), We(e._zod, "optin", () => t.in._zod.optin), We(e._zod, "optout", () => t.out._zod.optout), We(e._zod, "propValues", () => t.in._zod.propValues), e._zod.parse = (r, i) => {
    if (i.direction === "backward") {
      const a = t.out._zod.run(r, i);
      return a instanceof Promise ? a.then((c) => es(c, t.in, i)) : es(a, t.in, i);
    }
    const s = t.in._zod.run(r, i);
    return s instanceof Promise ? s.then((a) => es(a, t.out, i)) : es(s, t.out, i);
  };
});
function es(e, t, r) {
  return e.issues.length ? (e.aborted = !0, e) : t._zod.run({ value: e.value, issues: e.issues }, r);
}
const pA = /* @__PURE__ */ H("$ZodReadonly", (e, t) => {
  st.init(e, t), We(e._zod, "propValues", () => t.innerType._zod.propValues), We(e._zod, "values", () => t.innerType._zod.values), We(e._zod, "optin", () => t.innerType?._zod?.optin), We(e._zod, "optout", () => t.innerType?._zod?.optout), e._zod.parse = (r, i) => {
    if (i.direction === "backward")
      return t.innerType._zod.run(r, i);
    const s = t.innerType._zod.run(r, i);
    return s instanceof Promise ? s.then(Ih) : Ih(s);
  };
});
function Ih(e) {
  return e.value = Object.freeze(e.value), e;
}
const mA = /* @__PURE__ */ H("$ZodCustom", (e, t) => {
  nr.init(e, t), st.init(e, t), e._zod.parse = (r, i) => r, e._zod.check = (r) => {
    const i = r.value, s = t.fn(i);
    if (s instanceof Promise)
      return s.then((a) => bh(a, r, i, e));
    bh(s, r, i, e);
  };
});
function bh(e, t, r, i) {
  if (!e) {
    const s = {
      code: "custom",
      input: r,
      inst: i,
      // incorporates params.error into issue reporting
      path: [...i._zod.def.path ?? []],
      // incorporates params.error into issue reporting
      continue: !i._zod.def.abort
      // params: inst._zod.def.params,
    };
    i._zod.def.params && (s.params = i._zod.def.params), t.issues.push(Xi(s));
  }
}
var Sh;
class gA {
  constructor() {
    this._map = /* @__PURE__ */ new WeakMap(), this._idmap = /* @__PURE__ */ new Map();
  }
  add(t, ...r) {
    const i = r[0];
    return this._map.set(t, i), i && typeof i == "object" && "id" in i && this._idmap.set(i.id, t), this;
  }
  clear() {
    return this._map = /* @__PURE__ */ new WeakMap(), this._idmap = /* @__PURE__ */ new Map(), this;
  }
  remove(t) {
    const r = this._map.get(t);
    return r && typeof r == "object" && "id" in r && this._idmap.delete(r.id), this._map.delete(t), this;
  }
  get(t) {
    const r = t._zod.parent;
    if (r) {
      const i = { ...this.get(r) ?? {} };
      delete i.id;
      const s = { ...i, ...this._map.get(t) };
      return Object.keys(s).length ? s : void 0;
    }
    return this._map.get(t);
  }
  has(t) {
    return this._map.has(t);
  }
}
function _A() {
  return new gA();
}
(Sh = globalThis).__zod_globalRegistry ?? (Sh.__zod_globalRegistry = _A());
const Gi = globalThis.__zod_globalRegistry;
// @__NO_SIDE_EFFECTS__
function vA(e, t) {
  return new e({
    type: "string",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function yA(e, t) {
  return new e({
    type: "string",
    format: "email",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function Ch(e, t) {
  return new e({
    type: "string",
    format: "guid",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function wA(e, t) {
  return new e({
    type: "string",
    format: "uuid",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function EA(e, t) {
  return new e({
    type: "string",
    format: "uuid",
    check: "string_format",
    abort: !1,
    version: "v4",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function IA(e, t) {
  return new e({
    type: "string",
    format: "uuid",
    check: "string_format",
    abort: !1,
    version: "v6",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function bA(e, t) {
  return new e({
    type: "string",
    format: "uuid",
    check: "string_format",
    abort: !1,
    version: "v7",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function _g(e, t) {
  return new e({
    type: "string",
    format: "url",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function SA(e, t) {
  return new e({
    type: "string",
    format: "emoji",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function CA(e, t) {
  return new e({
    type: "string",
    format: "nanoid",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function PA(e, t) {
  return new e({
    type: "string",
    format: "cuid",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function TA(e, t) {
  return new e({
    type: "string",
    format: "cuid2",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function AA(e, t) {
  return new e({
    type: "string",
    format: "ulid",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function OA(e, t) {
  return new e({
    type: "string",
    format: "xid",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function RA(e, t) {
  return new e({
    type: "string",
    format: "ksuid",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function DA(e, t) {
  return new e({
    type: "string",
    format: "ipv4",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function xA(e, t) {
  return new e({
    type: "string",
    format: "ipv6",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function NA(e, t) {
  return new e({
    type: "string",
    format: "cidrv4",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function kA(e, t) {
  return new e({
    type: "string",
    format: "cidrv6",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function $A(e, t) {
  return new e({
    type: "string",
    format: "base64",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function MA(e, t) {
  return new e({
    type: "string",
    format: "base64url",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function LA(e, t) {
  return new e({
    type: "string",
    format: "e164",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function FA(e, t) {
  return new e({
    type: "string",
    format: "jwt",
    check: "string_format",
    abort: !1,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function UA(e, t) {
  return new e({
    type: "string",
    format: "datetime",
    check: "string_format",
    offset: !1,
    local: !1,
    precision: null,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function qA(e, t) {
  return new e({
    type: "string",
    format: "date",
    check: "string_format",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function zA(e, t) {
  return new e({
    type: "string",
    format: "time",
    check: "string_format",
    precision: null,
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function jA(e, t) {
  return new e({
    type: "string",
    format: "duration",
    check: "string_format",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function WA(e, t) {
  return new e({
    type: "number",
    checks: [],
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function BA(e, t) {
  return new e({
    type: "number",
    coerce: !0,
    checks: [],
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function HA(e, t) {
  return new e({
    type: "number",
    check: "number_format",
    abort: !1,
    format: "safeint",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function VA(e, t) {
  return new e({
    type: "boolean",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function GA(e, t) {
  return new e({
    type: "null",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function KA(e) {
  return new e({
    type: "any"
  });
}
// @__NO_SIDE_EFFECTS__
function ZA(e) {
  return new e({
    type: "unknown"
  });
}
// @__NO_SIDE_EFFECTS__
function YA(e, t) {
  return new e({
    type: "never",
    ...he(t)
  });
}
// @__NO_SIDE_EFFECTS__
function Ph(e, t) {
  return new ug({
    check: "less_than",
    ...he(t),
    value: e,
    inclusive: !1
  });
}
// @__NO_SIDE_EFFECTS__
function Wc(e, t) {
  return new ug({
    check: "less_than",
    ...he(t),
    value: e,
    inclusive: !0
  });
}
// @__NO_SIDE_EFFECTS__
function Th(e, t) {
  return new lg({
    check: "greater_than",
    ...he(t),
    value: e,
    inclusive: !1
  });
}
// @__NO_SIDE_EFFECTS__
function Bc(e, t) {
  return new lg({
    check: "greater_than",
    ...he(t),
    value: e,
    inclusive: !0
  });
}
// @__NO_SIDE_EFFECTS__
function Ah(e, t) {
  return new aT({
    check: "multiple_of",
    ...he(t),
    value: e
  });
}
// @__NO_SIDE_EFFECTS__
function vg(e, t) {
  return new uT({
    check: "max_length",
    ...he(t),
    maximum: e
  });
}
// @__NO_SIDE_EFFECTS__
function Zs(e, t) {
  return new lT({
    check: "min_length",
    ...he(t),
    minimum: e
  });
}
// @__NO_SIDE_EFFECTS__
function yg(e, t) {
  return new dT({
    check: "length_equals",
    ...he(t),
    length: e
  });
}
// @__NO_SIDE_EFFECTS__
function JA(e, t) {
  return new fT({
    check: "string_format",
    format: "regex",
    ...he(t),
    pattern: e
  });
}
// @__NO_SIDE_EFFECTS__
function XA(e) {
  return new hT({
    check: "string_format",
    format: "lowercase",
    ...he(e)
  });
}
// @__NO_SIDE_EFFECTS__
function QA(e) {
  return new pT({
    check: "string_format",
    format: "uppercase",
    ...he(e)
  });
}
// @__NO_SIDE_EFFECTS__
function eO(e, t) {
  return new mT({
    check: "string_format",
    format: "includes",
    ...he(t),
    includes: e
  });
}
// @__NO_SIDE_EFFECTS__
function tO(e, t) {
  return new gT({
    check: "string_format",
    format: "starts_with",
    ...he(t),
    prefix: e
  });
}
// @__NO_SIDE_EFFECTS__
function rO(e, t) {
  return new _T({
    check: "string_format",
    format: "ends_with",
    ...he(t),
    suffix: e
  });
}
// @__NO_SIDE_EFFECTS__
function yi(e) {
  return new vT({
    check: "overwrite",
    tx: e
  });
}
// @__NO_SIDE_EFFECTS__
function nO(e) {
  return /* @__PURE__ */ yi((t) => t.normalize(e));
}
// @__NO_SIDE_EFFECTS__
function iO() {
  return /* @__PURE__ */ yi((e) => e.trim());
}
// @__NO_SIDE_EFFECTS__
function oO() {
  return /* @__PURE__ */ yi((e) => e.toLowerCase());
}
// @__NO_SIDE_EFFECTS__
function sO() {
  return /* @__PURE__ */ yi((e) => e.toUpperCase());
}
// @__NO_SIDE_EFFECTS__
function aO() {
  return /* @__PURE__ */ yi((e) => fP(e));
}
// @__NO_SIDE_EFFECTS__
function cO(e, t, r) {
  return new e({
    type: "array",
    element: t,
    // get element() {
    //   return element;
    // },
    ...he(r)
  });
}
// @__NO_SIDE_EFFECTS__
function uO(e, t, r) {
  const i = he(r);
  return i.abort ?? (i.abort = !0), new e({
    type: "custom",
    check: "custom",
    fn: t,
    ...i
  });
}
// @__NO_SIDE_EFFECTS__
function lO(e, t, r) {
  return new e({
    type: "custom",
    check: "custom",
    fn: t,
    ...he(r)
  });
}
// @__NO_SIDE_EFFECTS__
function dO(e) {
  const t = /* @__PURE__ */ fO((r) => (r.addIssue = (i) => {
    if (typeof i == "string")
      r.issues.push(Xi(i, r.value, t._zod.def));
    else {
      const s = i;
      s.fatal && (s.continue = !1), s.code ?? (s.code = "custom"), s.input ?? (s.input = r.value), s.inst ?? (s.inst = t), s.continue ?? (s.continue = !t._zod.def.abort), r.issues.push(Xi(s));
    }
  }, e(r.value, r)));
  return t;
}
// @__NO_SIDE_EFFECTS__
function fO(e, t) {
  const r = new nr({
    check: "custom",
    ...he(t)
  });
  return r._zod.check = e, r;
}
function wg(e) {
  let t = e?.target ?? "draft-2020-12";
  return t === "draft-4" && (t = "draft-04"), t === "draft-7" && (t = "draft-07"), {
    processors: e.processors ?? {},
    metadataRegistry: e?.metadata ?? Gi,
    target: t,
    unrepresentable: e?.unrepresentable ?? "throw",
    override: e?.override ?? (() => {
    }),
    io: e?.io ?? "output",
    counter: 0,
    seen: /* @__PURE__ */ new Map(),
    cycles: e?.cycles ?? "ref",
    reused: e?.reused ?? "inline",
    external: e?.external ?? void 0
  };
}
function Et(e, t, r = { path: [], schemaPath: [] }) {
  var i;
  const s = e._zod.def, a = t.seen.get(e);
  if (a)
    return a.count++, r.schemaPath.includes(e) && (a.cycle = r.path), a.schema;
  const c = { schema: {}, count: 1, cycle: void 0, path: r.path };
  t.seen.set(e, c);
  const l = e._zod.toJSONSchema?.();
  if (l)
    c.schema = l;
  else {
    const h = {
      ...r,
      schemaPath: [...r.schemaPath, e],
      path: r.path
    };
    if (e._zod.processJSONSchema)
      e._zod.processJSONSchema(t, c.schema, h);
    else {
      const g = c.schema, v = t.processors[s.type];
      if (!v)
        throw new Error(`[toJSONSchema]: Non-representable type encountered: ${s.type}`);
      v(e, t, g, h);
    }
    const y = e._zod.parent;
    y && (c.ref || (c.ref = y), Et(y, t, h), t.seen.get(y).isParent = !0);
  }
  const d = t.metadataRegistry.get(e);
  return d && Object.assign(c.schema, d), t.io === "input" && Yt(e) && (delete c.schema.examples, delete c.schema.default), t.io === "input" && c.schema._prefault && ((i = c.schema).default ?? (i.default = c.schema._prefault)), delete c.schema._prefault, t.seen.get(e).schema;
}
function Eg(e, t) {
  const r = e.seen.get(t);
  if (!r)
    throw new Error("Unprocessed schema. This is a bug in Zod.");
  const i = /* @__PURE__ */ new Map();
  for (const c of e.seen.entries()) {
    const l = e.metadataRegistry.get(c[0])?.id;
    if (l) {
      const d = i.get(l);
      if (d && d !== c[0])
        throw new Error(`Duplicate schema id "${l}" detected during JSON Schema conversion. Two different schemas cannot share the same id when converted together.`);
      i.set(l, c[0]);
    }
  }
  const s = (c) => {
    const l = e.target === "draft-2020-12" ? "$defs" : "definitions";
    if (e.external) {
      const y = e.external.registry.get(c[0])?.id, g = e.external.uri ?? ((C) => C);
      if (y)
        return { ref: g(y) };
      const v = c[1].defId ?? c[1].schema.id ?? `schema${e.counter++}`;
      return c[1].defId = v, { defId: v, ref: `${g("__shared")}#/${l}/${v}` };
    }
    if (c[1] === r)
      return { ref: "#" };
    const m = `#/${l}/`, h = c[1].schema.id ?? `__schema${e.counter++}`;
    return { defId: h, ref: m + h };
  }, a = (c) => {
    if (c[1].schema.$ref)
      return;
    const l = c[1], { ref: d, defId: m } = s(c);
    l.def = { ...l.schema }, m && (l.defId = m);
    const h = l.schema;
    for (const y in h)
      delete h[y];
    h.$ref = d;
  };
  if (e.cycles === "throw")
    for (const c of e.seen.entries()) {
      const l = c[1];
      if (l.cycle)
        throw new Error(`Cycle detected: #/${l.cycle?.join("/")}/<root>

Set the \`cycles\` parameter to \`"ref"\` to resolve cyclical schemas with defs.`);
    }
  for (const c of e.seen.entries()) {
    const l = c[1];
    if (t === c[0]) {
      a(c);
      continue;
    }
    if (e.external) {
      const m = e.external.registry.get(c[0])?.id;
      if (t !== c[0] && m) {
        a(c);
        continue;
      }
    }
    if (e.metadataRegistry.get(c[0])?.id) {
      a(c);
      continue;
    }
    if (l.cycle) {
      a(c);
      continue;
    }
    if (l.count > 1 && e.reused === "ref") {
      a(c);
      continue;
    }
  }
}
function Ig(e, t) {
  const r = e.seen.get(t);
  if (!r)
    throw new Error("Unprocessed schema. This is a bug in Zod.");
  const i = (c) => {
    const l = e.seen.get(c);
    if (l.ref === null)
      return;
    const d = l.def ?? l.schema, m = { ...d }, h = l.ref;
    if (l.ref = null, h) {
      i(h);
      const g = e.seen.get(h), v = g.schema;
      if (v.$ref && (e.target === "draft-07" || e.target === "draft-04" || e.target === "openapi-3.0") ? (d.allOf = d.allOf ?? [], d.allOf.push(v)) : Object.assign(d, v), Object.assign(d, m), c._zod.parent === h)
        for (const P in d)
          P === "$ref" || P === "allOf" || P in m || delete d[P];
      if (v.$ref && g.def)
        for (const P in d)
          P === "$ref" || P === "allOf" || P in g.def && JSON.stringify(d[P]) === JSON.stringify(g.def[P]) && delete d[P];
    }
    const y = c._zod.parent;
    if (y && y !== h) {
      i(y);
      const g = e.seen.get(y);
      if (g?.schema.$ref && (d.$ref = g.schema.$ref, g.def))
        for (const v in d)
          v === "$ref" || v === "allOf" || v in g.def && JSON.stringify(d[v]) === JSON.stringify(g.def[v]) && delete d[v];
    }
    e.override({
      zodSchema: c,
      jsonSchema: d,
      path: l.path ?? []
    });
  };
  for (const c of [...e.seen.entries()].reverse())
    i(c[0]);
  const s = {};
  if (e.target === "draft-2020-12" ? s.$schema = "https://json-schema.org/draft/2020-12/schema" : e.target === "draft-07" ? s.$schema = "http://json-schema.org/draft-07/schema#" : e.target === "draft-04" ? s.$schema = "http://json-schema.org/draft-04/schema#" : e.target, e.external?.uri) {
    const c = e.external.registry.get(t)?.id;
    if (!c)
      throw new Error("Schema is missing an `id` property");
    s.$id = e.external.uri(c);
  }
  Object.assign(s, r.def ?? r.schema);
  const a = e.external?.defs ?? {};
  for (const c of e.seen.entries()) {
    const l = c[1];
    l.def && l.defId && (a[l.defId] = l.def);
  }
  e.external || Object.keys(a).length > 0 && (e.target === "draft-2020-12" ? s.$defs = a : s.definitions = a);
  try {
    const c = JSON.parse(JSON.stringify(s));
    return Object.defineProperty(c, "~standard", {
      value: {
        ...t["~standard"],
        jsonSchema: {
          input: Ys(t, "input", e.processors),
          output: Ys(t, "output", e.processors)
        }
      },
      enumerable: !1,
      writable: !1
    }), c;
  } catch {
    throw new Error("Error converting schema to JSON.");
  }
}
function Yt(e, t) {
  const r = t ?? { seen: /* @__PURE__ */ new Set() };
  if (r.seen.has(e))
    return !1;
  r.seen.add(e);
  const i = e._zod.def;
  if (i.type === "transform")
    return !0;
  if (i.type === "array")
    return Yt(i.element, r);
  if (i.type === "set")
    return Yt(i.valueType, r);
  if (i.type === "lazy")
    return Yt(i.getter(), r);
  if (i.type === "promise" || i.type === "optional" || i.type === "nonoptional" || i.type === "nullable" || i.type === "readonly" || i.type === "default" || i.type === "prefault")
    return Yt(i.innerType, r);
  if (i.type === "intersection")
    return Yt(i.left, r) || Yt(i.right, r);
  if (i.type === "record" || i.type === "map")
    return Yt(i.keyType, r) || Yt(i.valueType, r);
  if (i.type === "pipe")
    return Yt(i.in, r) || Yt(i.out, r);
  if (i.type === "object") {
    for (const s in i.shape)
      if (Yt(i.shape[s], r))
        return !0;
    return !1;
  }
  if (i.type === "union") {
    for (const s of i.options)
      if (Yt(s, r))
        return !0;
    return !1;
  }
  if (i.type === "tuple") {
    for (const s of i.items)
      if (Yt(s, r))
        return !0;
    return !!(i.rest && Yt(i.rest, r));
  }
  return !1;
}
const hO = (e, t = {}) => (r) => {
  const i = wg({ ...r, processors: t });
  return Et(e, i), Eg(i, e), Ig(i, e);
}, Ys = (e, t, r = {}) => (i) => {
  const { libraryOptions: s, target: a } = i ?? {}, c = wg({ ...s ?? {}, target: a, io: t, processors: r });
  return Et(e, c), Eg(c, e), Ig(c, e);
}, pO = {
  guid: "uuid",
  url: "uri",
  datetime: "date-time",
  json_string: "json-string",
  regex: ""
  // do not set
}, mO = (e, t, r, i) => {
  const s = r;
  s.type = "string";
  const { minimum: a, maximum: c, format: l, patterns: d, contentEncoding: m } = e._zod.bag;
  if (typeof a == "number" && (s.minLength = a), typeof c == "number" && (s.maxLength = c), l && (s.format = pO[l] ?? l, s.format === "" && delete s.format, l === "time" && delete s.format), m && (s.contentEncoding = m), d && d.size > 0) {
    const h = [...d];
    h.length === 1 ? s.pattern = h[0].source : h.length > 1 && (s.allOf = [
      ...h.map((y) => ({
        ...t.target === "draft-07" || t.target === "draft-04" || t.target === "openapi-3.0" ? { type: "string" } : {},
        pattern: y.source
      }))
    ]);
  }
}, gO = (e, t, r, i) => {
  const s = r, { minimum: a, maximum: c, format: l, multipleOf: d, exclusiveMaximum: m, exclusiveMinimum: h } = e._zod.bag;
  typeof l == "string" && l.includes("int") ? s.type = "integer" : s.type = "number", typeof h == "number" && (t.target === "draft-04" || t.target === "openapi-3.0" ? (s.minimum = h, s.exclusiveMinimum = !0) : s.exclusiveMinimum = h), typeof a == "number" && (s.minimum = a, typeof h == "number" && t.target !== "draft-04" && (h >= a ? delete s.minimum : delete s.exclusiveMinimum)), typeof m == "number" && (t.target === "draft-04" || t.target === "openapi-3.0" ? (s.maximum = m, s.exclusiveMaximum = !0) : s.exclusiveMaximum = m), typeof c == "number" && (s.maximum = c, typeof m == "number" && t.target !== "draft-04" && (m <= c ? delete s.maximum : delete s.exclusiveMaximum)), typeof d == "number" && (s.multipleOf = d);
}, _O = (e, t, r, i) => {
  r.type = "boolean";
}, vO = (e, t, r, i) => {
  t.target === "openapi-3.0" ? (r.type = "string", r.nullable = !0, r.enum = [null]) : r.type = "null";
}, yO = (e, t, r, i) => {
  r.not = {};
}, wO = (e, t, r, i) => {
}, EO = (e, t, r, i) => {
}, IO = (e, t, r, i) => {
  const s = e._zod.def, a = Jm(s.entries);
  a.every((c) => typeof c == "number") && (r.type = "number"), a.every((c) => typeof c == "string") && (r.type = "string"), r.enum = a;
}, bO = (e, t, r, i) => {
  const s = e._zod.def, a = [];
  for (const c of s.values)
    if (c === void 0) {
      if (t.unrepresentable === "throw")
        throw new Error("Literal `undefined` cannot be represented in JSON Schema");
    } else if (typeof c == "bigint") {
      if (t.unrepresentable === "throw")
        throw new Error("BigInt literals cannot be represented in JSON Schema");
      a.push(Number(c));
    } else
      a.push(c);
  if (a.length !== 0) if (a.length === 1) {
    const c = a[0];
    r.type = c === null ? "null" : typeof c, t.target === "draft-04" || t.target === "openapi-3.0" ? r.enum = [c] : r.const = c;
  } else
    a.every((c) => typeof c == "number") && (r.type = "number"), a.every((c) => typeof c == "string") && (r.type = "string"), a.every((c) => typeof c == "boolean") && (r.type = "boolean"), a.every((c) => c === null) && (r.type = "null"), r.enum = a;
}, SO = (e, t, r, i) => {
  if (t.unrepresentable === "throw")
    throw new Error("Custom types cannot be represented in JSON Schema");
}, CO = (e, t, r, i) => {
  if (t.unrepresentable === "throw")
    throw new Error("Transforms cannot be represented in JSON Schema");
}, PO = (e, t, r, i) => {
  const s = r, a = e._zod.def, { minimum: c, maximum: l } = e._zod.bag;
  typeof c == "number" && (s.minItems = c), typeof l == "number" && (s.maxItems = l), s.type = "array", s.items = Et(a.element, t, { ...i, path: [...i.path, "items"] });
}, TO = (e, t, r, i) => {
  const s = r, a = e._zod.def;
  s.type = "object", s.properties = {};
  const c = a.shape;
  for (const m in c)
    s.properties[m] = Et(c[m], t, {
      ...i,
      path: [...i.path, "properties", m]
    });
  const l = new Set(Object.keys(c)), d = new Set([...l].filter((m) => {
    const h = a.shape[m]._zod;
    return t.io === "input" ? h.optin === void 0 : h.optout === void 0;
  }));
  d.size > 0 && (s.required = Array.from(d)), a.catchall?._zod.def.type === "never" ? s.additionalProperties = !1 : a.catchall ? a.catchall && (s.additionalProperties = Et(a.catchall, t, {
    ...i,
    path: [...i.path, "additionalProperties"]
  })) : t.io === "output" && (s.additionalProperties = !1);
}, AO = (e, t, r, i) => {
  const s = e._zod.def, a = s.inclusive === !1, c = s.options.map((l, d) => Et(l, t, {
    ...i,
    path: [...i.path, a ? "oneOf" : "anyOf", d]
  }));
  a ? r.oneOf = c : r.anyOf = c;
}, OO = (e, t, r, i) => {
  const s = e._zod.def, a = Et(s.left, t, {
    ...i,
    path: [...i.path, "allOf", 0]
  }), c = Et(s.right, t, {
    ...i,
    path: [...i.path, "allOf", 1]
  }), l = (m) => "allOf" in m && Object.keys(m).length === 1, d = [
    ...l(a) ? a.allOf : [a],
    ...l(c) ? c.allOf : [c]
  ];
  r.allOf = d;
}, RO = (e, t, r, i) => {
  const s = r, a = e._zod.def;
  s.type = "object";
  const c = a.keyType, d = c._zod.bag?.patterns;
  if (a.mode === "loose" && d && d.size > 0) {
    const h = Et(a.valueType, t, {
      ...i,
      path: [...i.path, "patternProperties", "*"]
    });
    s.patternProperties = {};
    for (const y of d)
      s.patternProperties[y.source] = h;
  } else
    (t.target === "draft-07" || t.target === "draft-2020-12") && (s.propertyNames = Et(a.keyType, t, {
      ...i,
      path: [...i.path, "propertyNames"]
    })), s.additionalProperties = Et(a.valueType, t, {
      ...i,
      path: [...i.path, "additionalProperties"]
    });
  const m = c._zod.values;
  if (m) {
    const h = [...m].filter((y) => typeof y == "string" || typeof y == "number");
    h.length > 0 && (s.required = h);
  }
}, DO = (e, t, r, i) => {
  const s = e._zod.def, a = Et(s.innerType, t, i), c = t.seen.get(e);
  t.target === "openapi-3.0" ? (c.ref = s.innerType, r.nullable = !0) : r.anyOf = [a, { type: "null" }];
}, xO = (e, t, r, i) => {
  const s = e._zod.def;
  Et(s.innerType, t, i);
  const a = t.seen.get(e);
  a.ref = s.innerType;
}, NO = (e, t, r, i) => {
  const s = e._zod.def;
  Et(s.innerType, t, i);
  const a = t.seen.get(e);
  a.ref = s.innerType, r.default = JSON.parse(JSON.stringify(s.defaultValue));
}, kO = (e, t, r, i) => {
  const s = e._zod.def;
  Et(s.innerType, t, i);
  const a = t.seen.get(e);
  a.ref = s.innerType, t.io === "input" && (r._prefault = JSON.parse(JSON.stringify(s.defaultValue)));
}, $O = (e, t, r, i) => {
  const s = e._zod.def;
  Et(s.innerType, t, i);
  const a = t.seen.get(e);
  a.ref = s.innerType;
  let c;
  try {
    c = s.catchValue(void 0);
  } catch {
    throw new Error("Dynamic catch values are not supported in JSON Schema");
  }
  r.default = c;
}, MO = (e, t, r, i) => {
  const s = e._zod.def, a = t.io === "input" ? s.in._zod.def.type === "transform" ? s.out : s.in : s.out;
  Et(a, t, i);
  const c = t.seen.get(e);
  c.ref = a;
}, LO = (e, t, r, i) => {
  const s = e._zod.def;
  Et(s.innerType, t, i);
  const a = t.seen.get(e);
  a.ref = s.innerType, r.readOnly = !0;
}, bg = (e, t, r, i) => {
  const s = e._zod.def;
  Et(s.innerType, t, i);
  const a = t.seen.get(e);
  a.ref = s.innerType;
};
function la(e) {
  return !!e._zod;
}
function wn(e, t) {
  return la(e) ? ng(e, t) : e.safeParse(t);
}
function Sg(e) {
  if (!e)
    return;
  let t;
  if (la(e) ? t = e._zod?.def?.shape : t = e.shape, !!t) {
    if (typeof t == "function")
      try {
        return t();
      } catch {
        return;
      }
    return t;
  }
}
function FO(e) {
  if (la(e)) {
    const a = e._zod?.def;
    if (a) {
      if (a.value !== void 0)
        return a.value;
      if (Array.isArray(a.values) && a.values.length > 0)
        return a.values[0];
    }
  }
  const r = e._def;
  if (r) {
    if (r.value !== void 0)
      return r.value;
    if (Array.isArray(r.values) && r.values.length > 0)
      return r.values[0];
  }
  const i = e.value;
  if (i !== void 0)
    return i;
}
const UO = /* @__PURE__ */ H("ZodISODateTime", (e, t) => {
  xT.init(e, t), gt.init(e, t);
});
function Cg(e) {
  return /* @__PURE__ */ UA(UO, e);
}
const qO = /* @__PURE__ */ H("ZodISODate", (e, t) => {
  NT.init(e, t), gt.init(e, t);
});
function zO(e) {
  return /* @__PURE__ */ qA(qO, e);
}
const jO = /* @__PURE__ */ H("ZodISOTime", (e, t) => {
  kT.init(e, t), gt.init(e, t);
});
function WO(e) {
  return /* @__PURE__ */ zA(jO, e);
}
const BO = /* @__PURE__ */ H("ZodISODuration", (e, t) => {
  $T.init(e, t), gt.init(e, t);
});
function HO(e) {
  return /* @__PURE__ */ jA(BO, e);
}
const VO = (e, t) => {
  tg.init(e, t), e.name = "ZodError", Object.defineProperties(e, {
    format: {
      value: (r) => CP(e, r)
      // enumerable: false,
    },
    flatten: {
      value: (r) => SP(e, r)
      // enumerable: false,
    },
    addIssue: {
      value: (r) => {
        e.issues.push(r), e.message = JSON.stringify(e.issues, Tu, 2);
      }
      // enumerable: false,
    },
    addIssues: {
      value: (r) => {
        e.issues.push(...r), e.message = JSON.stringify(e.issues, Tu, 2);
      }
      // enumerable: false,
    },
    isEmpty: {
      get() {
        return e.issues.length === 0;
      }
      // enumerable: false,
    }
  });
}, br = H("ZodError", VO, {
  Parent: Error
}), GO = /* @__PURE__ */ Qu(br), KO = /* @__PURE__ */ el(br), ZO = /* @__PURE__ */ aa(br), YO = /* @__PURE__ */ ca(br), JO = /* @__PURE__ */ TP(br), XO = /* @__PURE__ */ AP(br), QO = /* @__PURE__ */ OP(br), eR = /* @__PURE__ */ RP(br), tR = /* @__PURE__ */ DP(br), rR = /* @__PURE__ */ xP(br), nR = /* @__PURE__ */ NP(br), iR = /* @__PURE__ */ kP(br), at = /* @__PURE__ */ H("ZodType", (e, t) => (st.init(e, t), Object.assign(e["~standard"], {
  jsonSchema: {
    input: Ys(e, "input"),
    output: Ys(e, "output")
  }
}), e.toJSONSchema = hO(e, {}), e.def = t, e.type = t.type, Object.defineProperty(e, "_def", { value: t }), e.check = (...r) => e.clone(Sn(t, {
  checks: [
    ...t.checks ?? [],
    ...r.map((i) => typeof i == "function" ? { _zod: { check: i, def: { check: "custom" }, onattach: [] } } : i)
  ]
}), {
  parent: !0
}), e.with = e.check, e.clone = (r, i) => Cn(e, r, i), e.brand = () => e, e.register = ((r, i) => (r.add(e, i), e)), e.parse = (r, i) => GO(e, r, i, { callee: e.parse }), e.safeParse = (r, i) => ZO(e, r, i), e.parseAsync = async (r, i) => KO(e, r, i, { callee: e.parseAsync }), e.safeParseAsync = async (r, i) => YO(e, r, i), e.spa = e.safeParseAsync, e.encode = (r, i) => JO(e, r, i), e.decode = (r, i) => XO(e, r, i), e.encodeAsync = async (r, i) => QO(e, r, i), e.decodeAsync = async (r, i) => eR(e, r, i), e.safeEncode = (r, i) => tR(e, r, i), e.safeDecode = (r, i) => rR(e, r, i), e.safeEncodeAsync = async (r, i) => nR(e, r, i), e.safeDecodeAsync = async (r, i) => iR(e, r, i), e.refine = (r, i) => e.check(XR(r, i)), e.superRefine = (r) => e.check(QR(r)), e.overwrite = (r) => e.check(/* @__PURE__ */ yi(r)), e.optional = () => pt(e), e.exactOptional = () => UR(e), e.nullable = () => Dh(e), e.nullish = () => pt(Dh(e)), e.nonoptional = (r) => HR(e, r), e.array = () => oe(e), e.or = (r) => dt([e, r]), e.and = (r) => nl(e, r), e.transform = (r) => Ru(e, Dg(r)), e.default = (r) => jR(e, r), e.prefault = (r) => BR(e, r), e.catch = (r) => GR(e, r), e.pipe = (r) => Ru(e, r), e.readonly = () => YR(e), e.describe = (r) => {
  const i = e.clone();
  return Gi.add(i, { description: r }), i;
}, Object.defineProperty(e, "description", {
  get() {
    return Gi.get(e)?.description;
  },
  configurable: !0
}), e.meta = (...r) => {
  if (r.length === 0)
    return Gi.get(e);
  const i = e.clone();
  return Gi.add(i, r[0]), i;
}, e.isOptional = () => e.safeParse(void 0).success, e.isNullable = () => e.safeParse(null).success, e.apply = (r) => r(e), e)), Pg = /* @__PURE__ */ H("_ZodString", (e, t) => {
  tl.init(e, t), at.init(e, t), e._zod.processJSONSchema = (i, s, a) => mO(e, i, s);
  const r = e._zod.bag;
  e.format = r.format ?? null, e.minLength = r.minimum ?? null, e.maxLength = r.maximum ?? null, e.regex = (...i) => e.check(/* @__PURE__ */ JA(...i)), e.includes = (...i) => e.check(/* @__PURE__ */ eO(...i)), e.startsWith = (...i) => e.check(/* @__PURE__ */ tO(...i)), e.endsWith = (...i) => e.check(/* @__PURE__ */ rO(...i)), e.min = (...i) => e.check(/* @__PURE__ */ Zs(...i)), e.max = (...i) => e.check(/* @__PURE__ */ vg(...i)), e.length = (...i) => e.check(/* @__PURE__ */ yg(...i)), e.nonempty = (...i) => e.check(/* @__PURE__ */ Zs(1, ...i)), e.lowercase = (i) => e.check(/* @__PURE__ */ XA(i)), e.uppercase = (i) => e.check(/* @__PURE__ */ QA(i)), e.trim = () => e.check(/* @__PURE__ */ iO()), e.normalize = (...i) => e.check(/* @__PURE__ */ nO(...i)), e.toLowerCase = () => e.check(/* @__PURE__ */ oO()), e.toUpperCase = () => e.check(/* @__PURE__ */ sO()), e.slugify = () => e.check(/* @__PURE__ */ aO());
}), oR = /* @__PURE__ */ H("ZodString", (e, t) => {
  tl.init(e, t), Pg.init(e, t), e.email = (r) => e.check(/* @__PURE__ */ yA(sR, r)), e.url = (r) => e.check(/* @__PURE__ */ _g(Tg, r)), e.jwt = (r) => e.check(/* @__PURE__ */ FA(IR, r)), e.emoji = (r) => e.check(/* @__PURE__ */ SA(cR, r)), e.guid = (r) => e.check(/* @__PURE__ */ Ch(Oh, r)), e.uuid = (r) => e.check(/* @__PURE__ */ wA(ts, r)), e.uuidv4 = (r) => e.check(/* @__PURE__ */ EA(ts, r)), e.uuidv6 = (r) => e.check(/* @__PURE__ */ IA(ts, r)), e.uuidv7 = (r) => e.check(/* @__PURE__ */ bA(ts, r)), e.nanoid = (r) => e.check(/* @__PURE__ */ CA(uR, r)), e.guid = (r) => e.check(/* @__PURE__ */ Ch(Oh, r)), e.cuid = (r) => e.check(/* @__PURE__ */ PA(lR, r)), e.cuid2 = (r) => e.check(/* @__PURE__ */ TA(dR, r)), e.ulid = (r) => e.check(/* @__PURE__ */ AA(fR, r)), e.base64 = (r) => e.check(/* @__PURE__ */ $A(yR, r)), e.base64url = (r) => e.check(/* @__PURE__ */ MA(wR, r)), e.xid = (r) => e.check(/* @__PURE__ */ OA(hR, r)), e.ksuid = (r) => e.check(/* @__PURE__ */ RA(pR, r)), e.ipv4 = (r) => e.check(/* @__PURE__ */ DA(mR, r)), e.ipv6 = (r) => e.check(/* @__PURE__ */ xA(gR, r)), e.cidrv4 = (r) => e.check(/* @__PURE__ */ NA(_R, r)), e.cidrv6 = (r) => e.check(/* @__PURE__ */ kA(vR, r)), e.e164 = (r) => e.check(/* @__PURE__ */ LA(ER, r)), e.datetime = (r) => e.check(Cg(r)), e.date = (r) => e.check(zO(r)), e.time = (r) => e.check(WO(r)), e.duration = (r) => e.check(HO(r));
});
function $(e) {
  return /* @__PURE__ */ vA(oR, e);
}
const gt = /* @__PURE__ */ H("ZodStringFormat", (e, t) => {
  lt.init(e, t), Pg.init(e, t);
}), sR = /* @__PURE__ */ H("ZodEmail", (e, t) => {
  bT.init(e, t), gt.init(e, t);
}), Oh = /* @__PURE__ */ H("ZodGUID", (e, t) => {
  ET.init(e, t), gt.init(e, t);
}), ts = /* @__PURE__ */ H("ZodUUID", (e, t) => {
  IT.init(e, t), gt.init(e, t);
}), Tg = /* @__PURE__ */ H("ZodURL", (e, t) => {
  ST.init(e, t), gt.init(e, t);
});
function aR(e) {
  return /* @__PURE__ */ _g(Tg, e);
}
const cR = /* @__PURE__ */ H("ZodEmoji", (e, t) => {
  CT.init(e, t), gt.init(e, t);
}), uR = /* @__PURE__ */ H("ZodNanoID", (e, t) => {
  PT.init(e, t), gt.init(e, t);
}), lR = /* @__PURE__ */ H("ZodCUID", (e, t) => {
  TT.init(e, t), gt.init(e, t);
}), dR = /* @__PURE__ */ H("ZodCUID2", (e, t) => {
  AT.init(e, t), gt.init(e, t);
}), fR = /* @__PURE__ */ H("ZodULID", (e, t) => {
  OT.init(e, t), gt.init(e, t);
}), hR = /* @__PURE__ */ H("ZodXID", (e, t) => {
  RT.init(e, t), gt.init(e, t);
}), pR = /* @__PURE__ */ H("ZodKSUID", (e, t) => {
  DT.init(e, t), gt.init(e, t);
}), mR = /* @__PURE__ */ H("ZodIPv4", (e, t) => {
  MT.init(e, t), gt.init(e, t);
}), gR = /* @__PURE__ */ H("ZodIPv6", (e, t) => {
  LT.init(e, t), gt.init(e, t);
}), _R = /* @__PURE__ */ H("ZodCIDRv4", (e, t) => {
  FT.init(e, t), gt.init(e, t);
}), vR = /* @__PURE__ */ H("ZodCIDRv6", (e, t) => {
  UT.init(e, t), gt.init(e, t);
}), yR = /* @__PURE__ */ H("ZodBase64", (e, t) => {
  qT.init(e, t), gt.init(e, t);
}), wR = /* @__PURE__ */ H("ZodBase64URL", (e, t) => {
  jT.init(e, t), gt.init(e, t);
}), ER = /* @__PURE__ */ H("ZodE164", (e, t) => {
  WT.init(e, t), gt.init(e, t);
}), IR = /* @__PURE__ */ H("ZodJWT", (e, t) => {
  HT.init(e, t), gt.init(e, t);
}), rl = /* @__PURE__ */ H("ZodNumber", (e, t) => {
  fg.init(e, t), at.init(e, t), e._zod.processJSONSchema = (i, s, a) => gO(e, i, s), e.gt = (i, s) => e.check(/* @__PURE__ */ Th(i, s)), e.gte = (i, s) => e.check(/* @__PURE__ */ Bc(i, s)), e.min = (i, s) => e.check(/* @__PURE__ */ Bc(i, s)), e.lt = (i, s) => e.check(/* @__PURE__ */ Ph(i, s)), e.lte = (i, s) => e.check(/* @__PURE__ */ Wc(i, s)), e.max = (i, s) => e.check(/* @__PURE__ */ Wc(i, s)), e.int = (i) => e.check(Rh(i)), e.safe = (i) => e.check(Rh(i)), e.positive = (i) => e.check(/* @__PURE__ */ Th(0, i)), e.nonnegative = (i) => e.check(/* @__PURE__ */ Bc(0, i)), e.negative = (i) => e.check(/* @__PURE__ */ Ph(0, i)), e.nonpositive = (i) => e.check(/* @__PURE__ */ Wc(0, i)), e.multipleOf = (i, s) => e.check(/* @__PURE__ */ Ah(i, s)), e.step = (i, s) => e.check(/* @__PURE__ */ Ah(i, s)), e.finite = () => e;
  const r = e._zod.bag;
  e.minValue = Math.max(r.minimum ?? Number.NEGATIVE_INFINITY, r.exclusiveMinimum ?? Number.NEGATIVE_INFINITY) ?? null, e.maxValue = Math.min(r.maximum ?? Number.POSITIVE_INFINITY, r.exclusiveMaximum ?? Number.POSITIVE_INFINITY) ?? null, e.isInt = (r.format ?? "").includes("int") || Number.isSafeInteger(r.multipleOf ?? 0.5), e.isFinite = !0, e.format = r.format ?? null;
});
function Ue(e) {
  return /* @__PURE__ */ WA(rl, e);
}
const bR = /* @__PURE__ */ H("ZodNumberFormat", (e, t) => {
  VT.init(e, t), rl.init(e, t);
});
function Rh(e) {
  return /* @__PURE__ */ HA(bR, e);
}
const SR = /* @__PURE__ */ H("ZodBoolean", (e, t) => {
  GT.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => _O(e, r, i);
});
function it(e) {
  return /* @__PURE__ */ VA(SR, e);
}
const CR = /* @__PURE__ */ H("ZodNull", (e, t) => {
  KT.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => vO(e, r, i);
});
function PR(e) {
  return /* @__PURE__ */ GA(CR, e);
}
const TR = /* @__PURE__ */ H("ZodAny", (e, t) => {
  ZT.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => wO();
});
function AR() {
  return /* @__PURE__ */ KA(TR);
}
const OR = /* @__PURE__ */ H("ZodUnknown", (e, t) => {
  YT.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => EO();
});
function mt() {
  return /* @__PURE__ */ ZA(OR);
}
const RR = /* @__PURE__ */ H("ZodNever", (e, t) => {
  JT.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => yO(e, r, i);
});
function DR(e) {
  return /* @__PURE__ */ YA(RR, e);
}
const xR = /* @__PURE__ */ H("ZodArray", (e, t) => {
  XT.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => PO(e, r, i, s), e.element = t.element, e.min = (r, i) => e.check(/* @__PURE__ */ Zs(r, i)), e.nonempty = (r) => e.check(/* @__PURE__ */ Zs(1, r)), e.max = (r, i) => e.check(/* @__PURE__ */ vg(r, i)), e.length = (r, i) => e.check(/* @__PURE__ */ yg(r, i)), e.unwrap = () => e.element;
});
function oe(e, t) {
  return /* @__PURE__ */ cO(xR, e, t);
}
const Ag = /* @__PURE__ */ H("ZodObject", (e, t) => {
  eA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => TO(e, r, i, s), We(e, "shape", () => t.shape), e.keyof = () => pr(Object.keys(e._zod.def.shape)), e.catchall = (r) => e.clone({ ...e._zod.def, catchall: r }), e.passthrough = () => e.clone({ ...e._zod.def, catchall: mt() }), e.loose = () => e.clone({ ...e._zod.def, catchall: mt() }), e.strict = () => e.clone({ ...e._zod.def, catchall: DR() }), e.strip = () => e.clone({ ...e._zod.def, catchall: void 0 }), e.extend = (r) => yP(e, r), e.safeExtend = (r) => wP(e, r), e.merge = (r) => EP(e, r), e.pick = (r) => _P(e, r), e.omit = (r) => vP(e, r), e.partial = (...r) => IP(xg, e, r[0]), e.required = (...r) => bP(Ng, e, r[0]);
});
function ce(e, t) {
  const r = {
    type: "object",
    shape: e ?? {},
    ...he(t)
  };
  return new Ag(r);
}
function Lt(e, t) {
  return new Ag({
    type: "object",
    shape: e,
    catchall: mt(),
    ...he(t)
  });
}
const Og = /* @__PURE__ */ H("ZodUnion", (e, t) => {
  mg.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => AO(e, r, i, s), e.options = t.options;
});
function dt(e, t) {
  return new Og({
    type: "union",
    options: e,
    ...he(t)
  });
}
const NR = /* @__PURE__ */ H("ZodDiscriminatedUnion", (e, t) => {
  Og.init(e, t), tA.init(e, t);
});
function Rg(e, t, r) {
  return new NR({
    type: "union",
    options: t,
    discriminator: e,
    ...he(r)
  });
}
const kR = /* @__PURE__ */ H("ZodIntersection", (e, t) => {
  rA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => OO(e, r, i, s);
});
function nl(e, t) {
  return new kR({
    type: "intersection",
    left: e,
    right: t
  });
}
const $R = /* @__PURE__ */ H("ZodRecord", (e, t) => {
  nA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => RO(e, r, i, s), e.keyType = t.keyType, e.valueType = t.valueType;
});
function ot(e, t, r) {
  return new $R({
    type: "record",
    keyType: e,
    valueType: t,
    ...he(r)
  });
}
const Ou = /* @__PURE__ */ H("ZodEnum", (e, t) => {
  iA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (i, s, a) => IO(e, i, s), e.enum = t.entries, e.options = Object.values(t.entries);
  const r = new Set(Object.keys(t.entries));
  e.extract = (i, s) => {
    const a = {};
    for (const c of i)
      if (r.has(c))
        a[c] = t.entries[c];
      else
        throw new Error(`Key ${c} not found in enum`);
    return new Ou({
      ...t,
      checks: [],
      ...he(s),
      entries: a
    });
  }, e.exclude = (i, s) => {
    const a = { ...t.entries };
    for (const c of i)
      if (r.has(c))
        delete a[c];
      else
        throw new Error(`Key ${c} not found in enum`);
    return new Ou({
      ...t,
      checks: [],
      ...he(s),
      entries: a
    });
  };
});
function pr(e, t) {
  const r = Array.isArray(e) ? Object.fromEntries(e.map((i) => [i, i])) : e;
  return new Ou({
    type: "enum",
    entries: r,
    ...he(t)
  });
}
const MR = /* @__PURE__ */ H("ZodLiteral", (e, t) => {
  oA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => bO(e, r, i), e.values = new Set(t.values), Object.defineProperty(e, "value", {
    get() {
      if (t.values.length > 1)
        throw new Error("This schema contains multiple valid literal values. Use `.values` instead.");
      return t.values[0];
    }
  });
});
function ge(e, t) {
  return new MR({
    type: "literal",
    values: Array.isArray(e) ? e : [e],
    ...he(t)
  });
}
const LR = /* @__PURE__ */ H("ZodTransform", (e, t) => {
  sA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => CO(e, r), e._zod.parse = (r, i) => {
    if (i.direction === "backward")
      throw new Zm(e.constructor.name);
    r.addIssue = (a) => {
      if (typeof a == "string")
        r.issues.push(Xi(a, r.value, t));
      else {
        const c = a;
        c.fatal && (c.continue = !1), c.code ?? (c.code = "custom"), c.input ?? (c.input = r.value), c.inst ?? (c.inst = e), r.issues.push(Xi(c));
      }
    };
    const s = t.transform(r.value, r);
    return s instanceof Promise ? s.then((a) => (r.value = a, r)) : (r.value = s, r);
  };
});
function Dg(e) {
  return new LR({
    type: "transform",
    transform: e
  });
}
const xg = /* @__PURE__ */ H("ZodOptional", (e, t) => {
  gg.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => bg(e, r, i, s), e.unwrap = () => e._zod.def.innerType;
});
function pt(e) {
  return new xg({
    type: "optional",
    innerType: e
  });
}
const FR = /* @__PURE__ */ H("ZodExactOptional", (e, t) => {
  aA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => bg(e, r, i, s), e.unwrap = () => e._zod.def.innerType;
});
function UR(e) {
  return new FR({
    type: "optional",
    innerType: e
  });
}
const qR = /* @__PURE__ */ H("ZodNullable", (e, t) => {
  cA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => DO(e, r, i, s), e.unwrap = () => e._zod.def.innerType;
});
function Dh(e) {
  return new qR({
    type: "nullable",
    innerType: e
  });
}
const zR = /* @__PURE__ */ H("ZodDefault", (e, t) => {
  uA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => NO(e, r, i, s), e.unwrap = () => e._zod.def.innerType, e.removeDefault = e.unwrap;
});
function jR(e, t) {
  return new zR({
    type: "default",
    innerType: e,
    get defaultValue() {
      return typeof t == "function" ? t() : Qm(t);
    }
  });
}
const WR = /* @__PURE__ */ H("ZodPrefault", (e, t) => {
  lA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => kO(e, r, i, s), e.unwrap = () => e._zod.def.innerType;
});
function BR(e, t) {
  return new WR({
    type: "prefault",
    innerType: e,
    get defaultValue() {
      return typeof t == "function" ? t() : Qm(t);
    }
  });
}
const Ng = /* @__PURE__ */ H("ZodNonOptional", (e, t) => {
  dA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => xO(e, r, i, s), e.unwrap = () => e._zod.def.innerType;
});
function HR(e, t) {
  return new Ng({
    type: "nonoptional",
    innerType: e,
    ...he(t)
  });
}
const VR = /* @__PURE__ */ H("ZodCatch", (e, t) => {
  fA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => $O(e, r, i, s), e.unwrap = () => e._zod.def.innerType, e.removeCatch = e.unwrap;
});
function GR(e, t) {
  return new VR({
    type: "catch",
    innerType: e,
    catchValue: typeof t == "function" ? t : () => t
  });
}
const KR = /* @__PURE__ */ H("ZodPipe", (e, t) => {
  hA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => MO(e, r, i, s), e.in = t.in, e.out = t.out;
});
function Ru(e, t) {
  return new KR({
    type: "pipe",
    in: e,
    out: t
    // ...util.normalizeParams(params),
  });
}
const ZR = /* @__PURE__ */ H("ZodReadonly", (e, t) => {
  pA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => LO(e, r, i, s), e.unwrap = () => e._zod.def.innerType;
});
function YR(e) {
  return new ZR({
    type: "readonly",
    innerType: e
  });
}
const kg = /* @__PURE__ */ H("ZodCustom", (e, t) => {
  mA.init(e, t), at.init(e, t), e._zod.processJSONSchema = (r, i, s) => SO(e, r);
});
function JR(e, t) {
  return /* @__PURE__ */ uO(kg, e ?? (() => !0), t);
}
function XR(e, t = {}) {
  return /* @__PURE__ */ lO(kg, e, t);
}
function QR(e) {
  return /* @__PURE__ */ dO(e);
}
function $g(e, t) {
  return Ru(Dg(e), t);
}
const e1 = {
  custom: "custom"
};
function t1(e) {
  return /* @__PURE__ */ BA(rl, e);
}
const da = "2025-11-25", r1 = [da, "2025-06-18", "2025-03-26", "2024-11-05", "2024-10-07"], jn = "io.modelcontextprotocol/related-task", fa = "2.0", Ct = JR((e) => e !== null && (typeof e == "object" || typeof e == "function")), Mg = dt([$(), Ue().int()]), Lg = $();
Lt({
  /**
   * Requested duration in milliseconds to retain task from creation.
   */
  ttl: Ue().optional(),
  /**
   * Time in milliseconds to wait between task status requests.
   */
  pollInterval: Ue().optional()
});
const n1 = ce({
  ttl: Ue().optional()
}), i1 = ce({
  taskId: $()
}), il = Lt({
  /**
   * If specified, the caller is requesting out-of-band progress notifications for this request (as represented by notifications/progress). The value of this parameter is an opaque token that will be attached to any subsequent notifications. The receiver is not obligated to provide these notifications.
   */
  progressToken: Mg.optional(),
  /**
   * If specified, this request is related to the provided task.
   */
  [jn]: i1.optional()
}), mr = ce({
  /**
   * See [General fields: `_meta`](/specification/draft/basic/index#meta) for notes on `_meta` usage.
   */
  _meta: il.optional()
}), ro = mr.extend({
  /**
   * If specified, the caller is requesting task-augmented execution for this request.
   * The request will return a CreateTaskResult immediately, and the actual result can be
   * retrieved later via tasks/result.
   *
   * Task augmentation is subject to capability negotiation - receivers MUST declare support
   * for task augmentation of specific request types in their capabilities.
   */
  task: n1.optional()
}), o1 = (e) => ro.safeParse(e).success, Ft = ce({
  method: $(),
  params: mr.loose().optional()
}), Sr = ce({
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: il.optional()
}), Cr = ce({
  method: $(),
  params: Sr.loose().optional()
}), Ut = Lt({
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: il.optional()
}), ha = dt([$(), Ue().int()]), Fg = ce({
  jsonrpc: ge(fa),
  id: ha,
  ...Ft.shape
}).strict(), Du = (e) => Fg.safeParse(e).success, Ug = ce({
  jsonrpc: ge(fa),
  ...Cr.shape
}).strict(), s1 = (e) => Ug.safeParse(e).success, ol = ce({
  jsonrpc: ge(fa),
  id: ha,
  result: Ut
}).strict(), Ki = (e) => ol.safeParse(e).success;
var Se;
(function(e) {
  e[e.ConnectionClosed = -32e3] = "ConnectionClosed", e[e.RequestTimeout = -32001] = "RequestTimeout", e[e.ParseError = -32700] = "ParseError", e[e.InvalidRequest = -32600] = "InvalidRequest", e[e.MethodNotFound = -32601] = "MethodNotFound", e[e.InvalidParams = -32602] = "InvalidParams", e[e.InternalError = -32603] = "InternalError", e[e.UrlElicitationRequired = -32042] = "UrlElicitationRequired";
})(Se || (Se = {}));
const sl = ce({
  jsonrpc: ge(fa),
  id: ha.optional(),
  error: ce({
    /**
     * The error type that occurred.
     */
    code: Ue().int(),
    /**
     * A short description of the error. The message SHOULD be limited to a concise single sentence.
     */
    message: $(),
    /**
     * Additional information about the error. The value of this member is defined by the sender (e.g. detailed error information, nested errors etc.).
     */
    data: mt().optional()
  })
}).strict(), a1 = (e) => sl.safeParse(e).success, Hc = dt([
  Fg,
  Ug,
  ol,
  sl
]);
dt([ol, sl]);
const hi = Ut.strict(), c1 = Sr.extend({
  /**
   * The ID of the request to cancel.
   *
   * This MUST correspond to the ID of a request previously issued in the same direction.
   */
  requestId: ha.optional(),
  /**
   * An optional string describing the reason for the cancellation. This MAY be logged or presented to the user.
   */
  reason: $().optional()
}), al = Cr.extend({
  method: ge("notifications/cancelled"),
  params: c1
}), u1 = ce({
  /**
   * URL or data URI for the icon.
   */
  src: $(),
  /**
   * Optional MIME type for the icon.
   */
  mimeType: $().optional(),
  /**
   * Optional array of strings that specify sizes at which the icon can be used.
   * Each string should be in WxH format (e.g., `"48x48"`, `"96x96"`) or `"any"` for scalable formats like SVG.
   *
   * If not provided, the client should assume that the icon can be used at any size.
   */
  sizes: oe($()).optional(),
  /**
   * Optional specifier for the theme this icon is designed for. `light` indicates
   * the icon is designed to be used with a light background, and `dark` indicates
   * the icon is designed to be used with a dark background.
   *
   * If not provided, the client should assume the icon can be used with any theme.
   */
  theme: pr(["light", "dark"]).optional()
}), no = ce({
  /**
   * Optional set of sized icons that the client can display in a user interface.
   *
   * Clients that support rendering icons MUST support at least the following MIME types:
   * - `image/png` - PNG images (safe, universal compatibility)
   * - `image/jpeg` (and `image/jpg`) - JPEG images (safe, universal compatibility)
   *
   * Clients that support rendering icons SHOULD also support:
   * - `image/svg+xml` - SVG images (scalable but requires security precautions)
   * - `image/webp` - WebP images (modern, efficient format)
   */
  icons: oe(u1).optional()
}), _i = ce({
  /** Intended for programmatic or logical use, but used as a display name in past specs or fallback */
  name: $(),
  /**
   * Intended for UI and end-user contexts — optimized to be human-readable and easily understood,
   * even by those unfamiliar with domain-specific terminology.
   *
   * If not provided, the name should be used for display (except for Tool,
   * where `annotations.title` should be given precedence over using `name`,
   * if present).
   */
  title: $().optional()
}), qg = _i.extend({
  ..._i.shape,
  ...no.shape,
  version: $(),
  /**
   * An optional URL of the website for this implementation.
   */
  websiteUrl: $().optional(),
  /**
   * An optional human-readable description of what this implementation does.
   *
   * This can be used by clients or servers to provide context about their purpose
   * and capabilities. For example, a server might describe the types of resources
   * or tools it provides, while a client might describe its intended use case.
   */
  description: $().optional()
}), l1 = nl(ce({
  applyDefaults: it().optional()
}), ot($(), mt())), d1 = $g((e) => e && typeof e == "object" && !Array.isArray(e) && Object.keys(e).length === 0 ? { form: {} } : e, nl(ce({
  form: l1.optional(),
  url: Ct.optional()
}), ot($(), mt()).optional())), f1 = Lt({
  /**
   * Present if the client supports listing tasks.
   */
  list: Ct.optional(),
  /**
   * Present if the client supports cancelling tasks.
   */
  cancel: Ct.optional(),
  /**
   * Capabilities for task creation on specific request types.
   */
  requests: Lt({
    /**
     * Task support for sampling requests.
     */
    sampling: Lt({
      createMessage: Ct.optional()
    }).optional(),
    /**
     * Task support for elicitation requests.
     */
    elicitation: Lt({
      create: Ct.optional()
    }).optional()
  }).optional()
}), h1 = Lt({
  /**
   * Present if the server supports listing tasks.
   */
  list: Ct.optional(),
  /**
   * Present if the server supports cancelling tasks.
   */
  cancel: Ct.optional(),
  /**
   * Capabilities for task creation on specific request types.
   */
  requests: Lt({
    /**
     * Task support for tool requests.
     */
    tools: Lt({
      call: Ct.optional()
    }).optional()
  }).optional()
}), p1 = ce({
  /**
   * Experimental, non-standard capabilities that the client supports.
   */
  experimental: ot($(), Ct).optional(),
  /**
   * Present if the client supports sampling from an LLM.
   */
  sampling: ce({
    /**
     * Present if the client supports context inclusion via includeContext parameter.
     * If not declared, servers SHOULD only use `includeContext: "none"` (or omit it).
     */
    context: Ct.optional(),
    /**
     * Present if the client supports tool use via tools and toolChoice parameters.
     */
    tools: Ct.optional()
  }).optional(),
  /**
   * Present if the client supports eliciting user input.
   */
  elicitation: d1.optional(),
  /**
   * Present if the client supports listing roots.
   */
  roots: ce({
    /**
     * Whether the client supports issuing notifications for changes to the roots list.
     */
    listChanged: it().optional()
  }).optional(),
  /**
   * Present if the client supports task creation.
   */
  tasks: f1.optional(),
  /**
   * Extensions that the client supports. Keys are extension identifiers (vendor-prefix/extension-name).
   */
  extensions: ot($(), Ct).optional()
}), m1 = mr.extend({
  /**
   * The latest version of the Model Context Protocol that the client supports. The client MAY decide to support older versions as well.
   */
  protocolVersion: $(),
  capabilities: p1,
  clientInfo: qg
}), g1 = Ft.extend({
  method: ge("initialize"),
  params: m1
}), _1 = ce({
  /**
   * Experimental, non-standard capabilities that the server supports.
   */
  experimental: ot($(), Ct).optional(),
  /**
   * Present if the server supports sending log messages to the client.
   */
  logging: Ct.optional(),
  /**
   * Present if the server supports sending completions to the client.
   */
  completions: Ct.optional(),
  /**
   * Present if the server offers any prompt templates.
   */
  prompts: ce({
    /**
     * Whether this server supports issuing notifications for changes to the prompt list.
     */
    listChanged: it().optional()
  }).optional(),
  /**
   * Present if the server offers any resources to read.
   */
  resources: ce({
    /**
     * Whether this server supports clients subscribing to resource updates.
     */
    subscribe: it().optional(),
    /**
     * Whether this server supports issuing notifications for changes to the resource list.
     */
    listChanged: it().optional()
  }).optional(),
  /**
   * Present if the server offers any tools to call.
   */
  tools: ce({
    /**
     * Whether this server supports issuing notifications for changes to the tool list.
     */
    listChanged: it().optional()
  }).optional(),
  /**
   * Present if the server supports task creation.
   */
  tasks: h1.optional(),
  /**
   * Extensions that the server supports. Keys are extension identifiers (vendor-prefix/extension-name).
   */
  extensions: ot($(), Ct).optional()
}), zg = Ut.extend({
  /**
   * The version of the Model Context Protocol that the server wants to use. This may not match the version that the client requested. If the client cannot support this version, it MUST disconnect.
   */
  protocolVersion: $(),
  capabilities: _1,
  serverInfo: qg,
  /**
   * Instructions describing how to use the server and its features.
   *
   * This can be used by clients to improve the LLM's understanding of available tools, resources, etc. It can be thought of like a "hint" to the model. For example, this information MAY be added to the system prompt.
   */
  instructions: $().optional()
}), jg = Cr.extend({
  method: ge("notifications/initialized"),
  params: Sr.optional()
}), v1 = (e) => jg.safeParse(e).success, cl = Ft.extend({
  method: ge("ping"),
  params: mr.optional()
}), y1 = ce({
  /**
   * The progress thus far. This should increase every time progress is made, even if the total is unknown.
   */
  progress: Ue(),
  /**
   * Total number of items to process (or total progress required), if known.
   */
  total: pt(Ue()),
  /**
   * An optional message describing the current progress.
   */
  message: pt($())
}), w1 = ce({
  ...Sr.shape,
  ...y1.shape,
  /**
   * The progress token which was given in the initial request, used to associate this notification with the request that is proceeding.
   */
  progressToken: Mg
}), ul = Cr.extend({
  method: ge("notifications/progress"),
  params: w1
}), E1 = mr.extend({
  /**
   * An opaque token representing the current pagination position.
   * If provided, the server should return results starting after this cursor.
   */
  cursor: Lg.optional()
}), io = Ft.extend({
  params: E1.optional()
}), oo = Ut.extend({
  /**
   * An opaque token representing the pagination position after the last returned result.
   * If present, there may be more results available.
   */
  nextCursor: Lg.optional()
}), I1 = pr(["working", "input_required", "completed", "failed", "cancelled"]), so = ce({
  taskId: $(),
  status: I1,
  /**
   * Time in milliseconds to keep task results available after completion.
   * If null, the task has unlimited lifetime until manually cleaned up.
   */
  ttl: dt([Ue(), PR()]),
  /**
   * ISO 8601 timestamp when the task was created.
   */
  createdAt: $(),
  /**
   * ISO 8601 timestamp when the task was last updated.
   */
  lastUpdatedAt: $(),
  pollInterval: pt(Ue()),
  /**
   * Optional diagnostic message for failed tasks or other status information.
   */
  statusMessage: pt($())
}), Qi = Ut.extend({
  task: so
}), b1 = Sr.merge(so), Js = Cr.extend({
  method: ge("notifications/tasks/status"),
  params: b1
}), ll = Ft.extend({
  method: ge("tasks/get"),
  params: mr.extend({
    taskId: $()
  })
}), dl = Ut.merge(so), fl = Ft.extend({
  method: ge("tasks/result"),
  params: mr.extend({
    taskId: $()
  })
});
Ut.loose();
const hl = io.extend({
  method: ge("tasks/list")
}), pl = oo.extend({
  tasks: oe(so)
}), ml = Ft.extend({
  method: ge("tasks/cancel"),
  params: mr.extend({
    taskId: $()
  })
}), S1 = Ut.merge(so), Wg = ce({
  /**
   * The URI of this resource.
   */
  uri: $(),
  /**
   * The MIME type of this resource, if known.
   */
  mimeType: pt($()),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), Bg = Wg.extend({
  /**
   * The text of the item. This must only be set if the item can actually be represented as text (not binary data).
   */
  text: $()
}), gl = $().refine((e) => {
  try {
    return atob(e), !0;
  } catch {
    return !1;
  }
}, { message: "Invalid Base64 string" }), Hg = Wg.extend({
  /**
   * A base64-encoded string representing the binary data of the item.
   */
  blob: gl
}), ao = pr(["user", "assistant"]), wi = ce({
  /**
   * Intended audience(s) for the resource.
   */
  audience: oe(ao).optional(),
  /**
   * Importance hint for the resource, from 0 (least) to 1 (most).
   */
  priority: Ue().min(0).max(1).optional(),
  /**
   * ISO 8601 timestamp for the most recent modification.
   */
  lastModified: Cg({ offset: !0 }).optional()
}), Vg = ce({
  ..._i.shape,
  ...no.shape,
  /**
   * The URI of this resource.
   */
  uri: $(),
  /**
   * A description of what this resource represents.
   *
   * This can be used by clients to improve the LLM's understanding of available resources. It can be thought of like a "hint" to the model.
   */
  description: pt($()),
  /**
   * The MIME type of this resource, if known.
   */
  mimeType: pt($()),
  /**
   * The size of the raw resource content, in bytes (i.e., before base64 encoding or any tokenization), if known.
   *
   * This can be used by Hosts to display file sizes and estimate context window usage.
   */
  size: pt(Ue()),
  /**
   * Optional annotations for the client.
   */
  annotations: wi.optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: pt(Lt({}))
}), C1 = ce({
  ..._i.shape,
  ...no.shape,
  /**
   * A URI template (according to RFC 6570) that can be used to construct resource URIs.
   */
  uriTemplate: $(),
  /**
   * A description of what this template is for.
   *
   * This can be used by clients to improve the LLM's understanding of available resources. It can be thought of like a "hint" to the model.
   */
  description: pt($()),
  /**
   * The MIME type for all resources that match this template. This should only be included if all resources matching this template have the same type.
   */
  mimeType: pt($()),
  /**
   * Optional annotations for the client.
   */
  annotations: wi.optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: pt(Lt({}))
}), P1 = io.extend({
  method: ge("resources/list")
}), Gg = oo.extend({
  resources: oe(Vg)
}), T1 = io.extend({
  method: ge("resources/templates/list")
}), Kg = oo.extend({
  resourceTemplates: oe(C1)
}), _l = mr.extend({
  /**
   * The URI of the resource to read. The URI can use any protocol; it is up to the server how to interpret it.
   *
   * @format uri
   */
  uri: $()
}), A1 = _l, O1 = Ft.extend({
  method: ge("resources/read"),
  params: A1
}), Zg = Ut.extend({
  contents: oe(dt([Bg, Hg]))
}), Yg = Cr.extend({
  method: ge("notifications/resources/list_changed"),
  params: Sr.optional()
}), R1 = _l, D1 = Ft.extend({
  method: ge("resources/subscribe"),
  params: R1
}), x1 = _l, N1 = Ft.extend({
  method: ge("resources/unsubscribe"),
  params: x1
}), k1 = Sr.extend({
  /**
   * The URI of the resource that has been updated. This might be a sub-resource of the one that the client actually subscribed to.
   */
  uri: $()
}), $1 = Cr.extend({
  method: ge("notifications/resources/updated"),
  params: k1
}), M1 = ce({
  /**
   * The name of the argument.
   */
  name: $(),
  /**
   * A human-readable description of the argument.
   */
  description: pt($()),
  /**
   * Whether this argument must be provided.
   */
  required: pt(it())
}), L1 = ce({
  ..._i.shape,
  ...no.shape,
  /**
   * An optional description of what this prompt provides
   */
  description: pt($()),
  /**
   * A list of arguments to use for templating the prompt.
   */
  arguments: pt(oe(M1)),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: pt(Lt({}))
}), F1 = io.extend({
  method: ge("prompts/list")
}), Jg = oo.extend({
  prompts: oe(L1)
}), U1 = mr.extend({
  /**
   * The name of the prompt or prompt template.
   */
  name: $(),
  /**
   * Arguments to use for templating the prompt.
   */
  arguments: ot($(), $()).optional()
}), q1 = Ft.extend({
  method: ge("prompts/get"),
  params: U1
}), vl = ce({
  type: ge("text"),
  /**
   * The text content of the message.
   */
  text: $(),
  /**
   * Optional annotations for the client.
   */
  annotations: wi.optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), yl = ce({
  type: ge("image"),
  /**
   * The base64-encoded image data.
   */
  data: gl,
  /**
   * The MIME type of the image. Different providers may support different image types.
   */
  mimeType: $(),
  /**
   * Optional annotations for the client.
   */
  annotations: wi.optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), wl = ce({
  type: ge("audio"),
  /**
   * The base64-encoded audio data.
   */
  data: gl,
  /**
   * The MIME type of the audio. Different providers may support different audio types.
   */
  mimeType: $(),
  /**
   * Optional annotations for the client.
   */
  annotations: wi.optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), z1 = ce({
  type: ge("tool_use"),
  /**
   * The name of the tool to invoke.
   * Must match a tool name from the request's tools array.
   */
  name: $(),
  /**
   * Unique identifier for this tool call.
   * Used to correlate with ToolResultContent in subsequent messages.
   */
  id: $(),
  /**
   * Arguments to pass to the tool.
   * Must conform to the tool's inputSchema.
   */
  input: ot($(), mt()),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), j1 = ce({
  type: ge("resource"),
  resource: dt([Bg, Hg]),
  /**
   * Optional annotations for the client.
   */
  annotations: wi.optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), W1 = Vg.extend({
  type: ge("resource_link")
}), El = dt([
  vl,
  yl,
  wl,
  W1,
  j1
]), B1 = ce({
  role: ao,
  content: El
}), Xg = Ut.extend({
  /**
   * An optional description for the prompt.
   */
  description: $().optional(),
  messages: oe(B1)
}), Qg = Cr.extend({
  method: ge("notifications/prompts/list_changed"),
  params: Sr.optional()
}), H1 = ce({
  /**
   * A human-readable title for the tool.
   */
  title: $().optional(),
  /**
   * If true, the tool does not modify its environment.
   *
   * Default: false
   */
  readOnlyHint: it().optional(),
  /**
   * If true, the tool may perform destructive updates to its environment.
   * If false, the tool performs only additive updates.
   *
   * (This property is meaningful only when `readOnlyHint == false`)
   *
   * Default: true
   */
  destructiveHint: it().optional(),
  /**
   * If true, calling the tool repeatedly with the same arguments
   * will have no additional effect on the its environment.
   *
   * (This property is meaningful only when `readOnlyHint == false`)
   *
   * Default: false
   */
  idempotentHint: it().optional(),
  /**
   * If true, this tool may interact with an "open world" of external
   * entities. If false, the tool's domain of interaction is closed.
   * For example, the world of a web search tool is open, whereas that
   * of a memory tool is not.
   *
   * Default: true
   */
  openWorldHint: it().optional()
}), V1 = ce({
  /**
   * Indicates the tool's preference for task-augmented execution.
   * - "required": Clients MUST invoke the tool as a task
   * - "optional": Clients MAY invoke the tool as a task or normal request
   * - "forbidden": Clients MUST NOT attempt to invoke the tool as a task
   *
   * If not present, defaults to "forbidden".
   */
  taskSupport: pr(["required", "optional", "forbidden"]).optional()
}), e_ = ce({
  ..._i.shape,
  ...no.shape,
  /**
   * A human-readable description of the tool.
   */
  description: $().optional(),
  /**
   * A JSON Schema 2020-12 object defining the expected parameters for the tool.
   * Must have type: 'object' at the root level per MCP spec.
   */
  inputSchema: ce({
    type: ge("object"),
    properties: ot($(), Ct).optional(),
    required: oe($()).optional()
  }).catchall(mt()),
  /**
   * An optional JSON Schema 2020-12 object defining the structure of the tool's output
   * returned in the structuredContent field of a CallToolResult.
   * Must have type: 'object' at the root level per MCP spec.
   */
  outputSchema: ce({
    type: ge("object"),
    properties: ot($(), Ct).optional(),
    required: oe($()).optional()
  }).catchall(mt()).optional(),
  /**
   * Optional additional tool information.
   */
  annotations: H1.optional(),
  /**
   * Execution-related properties for this tool.
   */
  execution: V1.optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), G1 = io.extend({
  method: ge("tools/list")
}), t_ = oo.extend({
  tools: oe(e_)
}), pa = Ut.extend({
  /**
   * A list of content objects that represent the result of the tool call.
   *
   * If the Tool does not define an outputSchema, this field MUST be present in the result.
   * For backwards compatibility, this field is always present, but it may be empty.
   */
  content: oe(El).default([]),
  /**
   * An object containing structured tool output.
   *
   * If the Tool defines an outputSchema, this field MUST be present in the result, and contain a JSON object that matches the schema.
   */
  structuredContent: ot($(), mt()).optional(),
  /**
   * Whether the tool call ended in an error.
   *
   * If not set, this is assumed to be false (the call was successful).
   *
   * Any errors that originate from the tool SHOULD be reported inside the result
   * object, with `isError` set to true, _not_ as an MCP protocol-level error
   * response. Otherwise, the LLM would not be able to see that an error occurred
   * and self-correct.
   *
   * However, any errors in _finding_ the tool, an error indicating that the
   * server does not support tool calls, or any other exceptional conditions,
   * should be reported as an MCP error response.
   */
  isError: it().optional()
});
pa.or(Ut.extend({
  toolResult: mt()
}));
const K1 = ro.extend({
  /**
   * The name of the tool to call.
   */
  name: $(),
  /**
   * Arguments to pass to the tool.
   */
  arguments: ot($(), mt()).optional()
}), Z1 = Ft.extend({
  method: ge("tools/call"),
  params: K1
}), r_ = Cr.extend({
  method: ge("notifications/tools/list_changed"),
  params: Sr.optional()
}), Y1 = ce({
  /**
   * If true, the list will be refreshed automatically when a list changed notification is received.
   * The callback will be called with the updated list.
   *
   * If false, the callback will be called with null items, allowing manual refresh.
   *
   * @default true
   */
  autoRefresh: it().default(!0),
  /**
   * Debounce time in milliseconds for list changed notification processing.
   *
   * Multiple notifications received within this timeframe will only trigger one refresh.
   * Set to 0 to disable debouncing.
   *
   * @default 300
   */
  debounceMs: Ue().int().nonnegative().default(300)
}), n_ = pr(["debug", "info", "notice", "warning", "error", "critical", "alert", "emergency"]), J1 = mr.extend({
  /**
   * The level of logging that the client wants to receive from the server. The server should send all logs at this level and higher (i.e., more severe) to the client as notifications/logging/message.
   */
  level: n_
}), X1 = Ft.extend({
  method: ge("logging/setLevel"),
  params: J1
}), Q1 = Sr.extend({
  /**
   * The severity of this log message.
   */
  level: n_,
  /**
   * An optional name of the logger issuing this message.
   */
  logger: $().optional(),
  /**
   * The data to be logged, such as a string message or an object. Any JSON serializable type is allowed here.
   */
  data: mt()
}), eD = Cr.extend({
  method: ge("notifications/message"),
  params: Q1
}), tD = ce({
  /**
   * A hint for a model name.
   */
  name: $().optional()
}), rD = ce({
  /**
   * Optional hints to use for model selection.
   */
  hints: oe(tD).optional(),
  /**
   * How much to prioritize cost when selecting a model.
   */
  costPriority: Ue().min(0).max(1).optional(),
  /**
   * How much to prioritize sampling speed (latency) when selecting a model.
   */
  speedPriority: Ue().min(0).max(1).optional(),
  /**
   * How much to prioritize intelligence and capabilities when selecting a model.
   */
  intelligencePriority: Ue().min(0).max(1).optional()
}), nD = ce({
  /**
   * Controls when tools are used:
   * - "auto": Model decides whether to use tools (default)
   * - "required": Model MUST use at least one tool before completing
   * - "none": Model MUST NOT use any tools
   */
  mode: pr(["auto", "required", "none"]).optional()
}), iD = ce({
  type: ge("tool_result"),
  toolUseId: $().describe("The unique identifier for the corresponding tool call."),
  content: oe(El).default([]),
  structuredContent: ce({}).loose().optional(),
  isError: it().optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), oD = Rg("type", [vl, yl, wl]), Xs = Rg("type", [
  vl,
  yl,
  wl,
  z1,
  iD
]), sD = ce({
  role: ao,
  content: dt([Xs, oe(Xs)]),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), aD = ro.extend({
  messages: oe(sD),
  /**
   * The server's preferences for which model to select. The client MAY modify or omit this request.
   */
  modelPreferences: rD.optional(),
  /**
   * An optional system prompt the server wants to use for sampling. The client MAY modify or omit this prompt.
   */
  systemPrompt: $().optional(),
  /**
   * A request to include context from one or more MCP servers (including the caller), to be attached to the prompt.
   * The client MAY ignore this request.
   *
   * Default is "none". Values "thisServer" and "allServers" are soft-deprecated. Servers SHOULD only use these values if the client
   * declares ClientCapabilities.sampling.context. These values may be removed in future spec releases.
   */
  includeContext: pr(["none", "thisServer", "allServers"]).optional(),
  temperature: Ue().optional(),
  /**
   * The requested maximum number of tokens to sample (to prevent runaway completions).
   *
   * The client MAY choose to sample fewer tokens than the requested maximum.
   */
  maxTokens: Ue().int(),
  stopSequences: oe($()).optional(),
  /**
   * Optional metadata to pass through to the LLM provider. The format of this metadata is provider-specific.
   */
  metadata: Ct.optional(),
  /**
   * Tools that the model may use during generation.
   * The client MUST return an error if this field is provided but ClientCapabilities.sampling.tools is not declared.
   */
  tools: oe(e_).optional(),
  /**
   * Controls how the model uses tools.
   * The client MUST return an error if this field is provided but ClientCapabilities.sampling.tools is not declared.
   * Default is `{ mode: "auto" }`.
   */
  toolChoice: nD.optional()
}), i_ = Ft.extend({
  method: ge("sampling/createMessage"),
  params: aD
}), o_ = Ut.extend({
  /**
   * The name of the model that generated the message.
   */
  model: $(),
  /**
   * The reason why sampling stopped, if known.
   *
   * Standard values:
   * - "endTurn": Natural end of the assistant's turn
   * - "stopSequence": A stop sequence was encountered
   * - "maxTokens": Maximum token limit was reached
   *
   * This field is an open string to allow for provider-specific stop reasons.
   */
  stopReason: pt(pr(["endTurn", "stopSequence", "maxTokens"]).or($())),
  role: ao,
  /**
   * Response content. Single content block (text, image, or audio).
   */
  content: oD
}), s_ = Ut.extend({
  /**
   * The name of the model that generated the message.
   */
  model: $(),
  /**
   * The reason why sampling stopped, if known.
   *
   * Standard values:
   * - "endTurn": Natural end of the assistant's turn
   * - "stopSequence": A stop sequence was encountered
   * - "maxTokens": Maximum token limit was reached
   * - "toolUse": The model wants to use one or more tools
   *
   * This field is an open string to allow for provider-specific stop reasons.
   */
  stopReason: pt(pr(["endTurn", "stopSequence", "maxTokens", "toolUse"]).or($())),
  role: ao,
  /**
   * Response content. May be a single block or array. May include ToolUseContent if stopReason is "toolUse".
   */
  content: dt([Xs, oe(Xs)])
}), cD = ce({
  type: ge("boolean"),
  title: $().optional(),
  description: $().optional(),
  default: it().optional()
}), uD = ce({
  type: ge("string"),
  title: $().optional(),
  description: $().optional(),
  minLength: Ue().optional(),
  maxLength: Ue().optional(),
  format: pr(["email", "uri", "date", "date-time"]).optional(),
  default: $().optional()
}), lD = ce({
  type: pr(["number", "integer"]),
  title: $().optional(),
  description: $().optional(),
  minimum: Ue().optional(),
  maximum: Ue().optional(),
  default: Ue().optional()
}), dD = ce({
  type: ge("string"),
  title: $().optional(),
  description: $().optional(),
  enum: oe($()),
  default: $().optional()
}), fD = ce({
  type: ge("string"),
  title: $().optional(),
  description: $().optional(),
  oneOf: oe(ce({
    const: $(),
    title: $()
  })),
  default: $().optional()
}), hD = ce({
  type: ge("string"),
  title: $().optional(),
  description: $().optional(),
  enum: oe($()),
  enumNames: oe($()).optional(),
  default: $().optional()
}), pD = dt([dD, fD]), mD = ce({
  type: ge("array"),
  title: $().optional(),
  description: $().optional(),
  minItems: Ue().optional(),
  maxItems: Ue().optional(),
  items: ce({
    type: ge("string"),
    enum: oe($())
  }),
  default: oe($()).optional()
}), gD = ce({
  type: ge("array"),
  title: $().optional(),
  description: $().optional(),
  minItems: Ue().optional(),
  maxItems: Ue().optional(),
  items: ce({
    anyOf: oe(ce({
      const: $(),
      title: $()
    }))
  }),
  default: oe($()).optional()
}), _D = dt([mD, gD]), vD = dt([hD, pD, _D]), yD = dt([vD, cD, uD, lD]), wD = ro.extend({
  /**
   * The elicitation mode.
   *
   * Optional for backward compatibility. Clients MUST treat missing mode as "form".
   */
  mode: ge("form").optional(),
  /**
   * The message to present to the user describing what information is being requested.
   */
  message: $(),
  /**
   * A restricted subset of JSON Schema.
   * Only top-level properties are allowed, without nesting.
   */
  requestedSchema: ce({
    type: ge("object"),
    properties: ot($(), yD),
    required: oe($()).optional()
  })
}), ED = ro.extend({
  /**
   * The elicitation mode.
   */
  mode: ge("url"),
  /**
   * The message to present to the user explaining why the interaction is needed.
   */
  message: $(),
  /**
   * The ID of the elicitation, which must be unique within the context of the server.
   * The client MUST treat this ID as an opaque value.
   */
  elicitationId: $(),
  /**
   * The URL that the user should navigate to.
   */
  url: $().url()
}), ID = dt([wD, ED]), a_ = Ft.extend({
  method: ge("elicitation/create"),
  params: ID
}), bD = Sr.extend({
  /**
   * The ID of the elicitation that completed.
   */
  elicitationId: $()
}), SD = Cr.extend({
  method: ge("notifications/elicitation/complete"),
  params: bD
}), c_ = Ut.extend({
  /**
   * The user action in response to the elicitation.
   * - "accept": User submitted the form/confirmed the action
   * - "decline": User explicitly decline the action
   * - "cancel": User dismissed without making an explicit choice
   */
  action: pr(["accept", "decline", "cancel"]),
  /**
   * The submitted form data, only present when action is "accept".
   * Contains values matching the requested schema.
   * Per MCP spec, content is "typically omitted" for decline/cancel actions.
   * We normalize null to undefined for leniency while maintaining type compatibility.
   */
  content: $g((e) => e === null ? void 0 : e, ot($(), dt([$(), Ue(), it(), oe($())])).optional())
}), CD = ce({
  type: ge("ref/resource"),
  /**
   * The URI or URI template of the resource.
   */
  uri: $()
}), PD = ce({
  type: ge("ref/prompt"),
  /**
   * The name of the prompt or prompt template
   */
  name: $()
}), TD = mr.extend({
  ref: dt([PD, CD]),
  /**
   * The argument's information
   */
  argument: ce({
    /**
     * The name of the argument
     */
    name: $(),
    /**
     * The value of the argument to use for completion matching.
     */
    value: $()
  }),
  context: ce({
    /**
     * Previously-resolved variables in a URI template or prompt.
     */
    arguments: ot($(), $()).optional()
  }).optional()
}), AD = Ft.extend({
  method: ge("completion/complete"),
  params: TD
}), u_ = Ut.extend({
  completion: Lt({
    /**
     * An array of completion values. Must not exceed 100 items.
     */
    values: oe($()).max(100),
    /**
     * The total number of completion options available. This can exceed the number of values actually sent in the response.
     */
    total: pt(Ue().int()),
    /**
     * Indicates whether there are additional completion options beyond those provided in the current response, even if the exact total is unknown.
     */
    hasMore: pt(it())
  })
}), OD = ce({
  /**
   * The URI identifying the root. This *must* start with file:// for now.
   */
  uri: $().startsWith("file://"),
  /**
   * An optional name for the root.
   */
  name: $().optional(),
  /**
   * See [MCP specification](https://github.com/modelcontextprotocol/modelcontextprotocol/blob/47339c03c143bb4ec01a26e721a1b8fe66634ebe/docs/specification/draft/basic/index.mdx#general-fields)
   * for notes on _meta usage.
   */
  _meta: ot($(), mt()).optional()
}), RD = Ft.extend({
  method: ge("roots/list"),
  params: mr.optional()
}), DD = Ut.extend({
  roots: oe(OD)
}), xD = Cr.extend({
  method: ge("notifications/roots/list_changed"),
  params: Sr.optional()
});
dt([
  cl,
  g1,
  AD,
  X1,
  q1,
  F1,
  P1,
  T1,
  O1,
  D1,
  N1,
  Z1,
  G1,
  ll,
  fl,
  hl,
  ml
]);
dt([
  al,
  ul,
  jg,
  xD,
  Js
]);
dt([
  hi,
  o_,
  s_,
  c_,
  DD,
  dl,
  pl,
  Qi
]);
dt([
  cl,
  i_,
  a_,
  RD,
  ll,
  fl,
  hl,
  ml
]);
dt([
  al,
  ul,
  eD,
  $1,
  Yg,
  r_,
  Qg,
  Js,
  SD
]);
dt([
  hi,
  zg,
  u_,
  Xg,
  Jg,
  Gg,
  Kg,
  Zg,
  pa,
  t_,
  dl,
  pl,
  Qi
]);
class Ee extends Error {
  constructor(t, r, i) {
    super(`MCP error ${t}: ${r}`), this.code = t, this.data = i, this.name = "McpError";
  }
  /**
   * Factory method to create the appropriate error type based on the error code and data
   */
  static fromError(t, r, i) {
    if (t === Se.UrlElicitationRequired && i) {
      const s = i;
      if (s.elicitations)
        return new ND(s.elicitations, r);
    }
    return new Ee(t, r, i);
  }
}
class ND extends Ee {
  constructor(t, r = `URL elicitation${t.length > 1 ? "s" : ""} required`) {
    super(Se.UrlElicitationRequired, r, {
      elicitations: t
    });
  }
  get elicitations() {
    return this.data?.elicitations ?? [];
  }
}
function Mn(e) {
  return e === "completed" || e === "failed" || e === "cancelled";
}
new Set("ABCDEFGHIJKLMNOPQRSTUVXYZabcdefghijklmnopqrstuvxyz0123456789");
function xh(e) {
  const r = Sg(e)?.method;
  if (!r)
    throw new Error("Schema is missing a method literal");
  const i = FO(r);
  if (typeof i != "string")
    throw new Error("Schema method literal must be a string");
  return i;
}
function Nh(e, t) {
  const r = wn(e, t);
  if (!r.success)
    throw r.error;
  return r.data;
}
const kD = 6e4;
class $D {
  constructor(t) {
    this._options = t, this._requestMessageId = 0, this._requestHandlers = /* @__PURE__ */ new Map(), this._requestHandlerAbortControllers = /* @__PURE__ */ new Map(), this._notificationHandlers = /* @__PURE__ */ new Map(), this._responseHandlers = /* @__PURE__ */ new Map(), this._progressHandlers = /* @__PURE__ */ new Map(), this._timeoutInfo = /* @__PURE__ */ new Map(), this._pendingDebouncedNotifications = /* @__PURE__ */ new Set(), this._taskProgressTokens = /* @__PURE__ */ new Map(), this._requestResolvers = /* @__PURE__ */ new Map(), this.setNotificationHandler(al, (r) => {
      this._oncancel(r);
    }), this.setNotificationHandler(ul, (r) => {
      this._onprogress(r);
    }), this.setRequestHandler(
      cl,
      // Automatic pong by default.
      (r) => ({})
    ), this._taskStore = t?.taskStore, this._taskMessageQueue = t?.taskMessageQueue, this._taskStore && (this.setRequestHandler(ll, async (r, i) => {
      const s = await this._taskStore.getTask(r.params.taskId, i.sessionId);
      if (!s)
        throw new Ee(Se.InvalidParams, "Failed to retrieve task: Task not found");
      return {
        ...s
      };
    }), this.setRequestHandler(fl, async (r, i) => {
      const s = async () => {
        const a = r.params.taskId;
        if (this._taskMessageQueue) {
          let l;
          for (; l = await this._taskMessageQueue.dequeue(a, i.sessionId); ) {
            if (l.type === "response" || l.type === "error") {
              const d = l.message, m = d.id, h = this._requestResolvers.get(m);
              if (h)
                if (this._requestResolvers.delete(m), l.type === "response")
                  h(d);
                else {
                  const y = d, g = new Ee(y.error.code, y.error.message, y.error.data);
                  h(g);
                }
              else {
                const y = l.type === "response" ? "Response" : "Error";
                this._onerror(new Error(`${y} handler missing for request ${m}`));
              }
              continue;
            }
            await this._transport?.send(l.message, { relatedRequestId: i.requestId });
          }
        }
        const c = await this._taskStore.getTask(a, i.sessionId);
        if (!c)
          throw new Ee(Se.InvalidParams, `Task not found: ${a}`);
        if (!Mn(c.status))
          return await this._waitForTaskUpdate(a, i.signal), await s();
        if (Mn(c.status)) {
          const l = await this._taskStore.getTaskResult(a, i.sessionId);
          return this._clearTaskQueue(a), {
            ...l,
            _meta: {
              ...l._meta,
              [jn]: {
                taskId: a
              }
            }
          };
        }
        return await s();
      };
      return await s();
    }), this.setRequestHandler(hl, async (r, i) => {
      try {
        const { tasks: s, nextCursor: a } = await this._taskStore.listTasks(r.params?.cursor, i.sessionId);
        return {
          tasks: s,
          nextCursor: a,
          _meta: {}
        };
      } catch (s) {
        throw new Ee(Se.InvalidParams, `Failed to list tasks: ${s instanceof Error ? s.message : String(s)}`);
      }
    }), this.setRequestHandler(ml, async (r, i) => {
      try {
        const s = await this._taskStore.getTask(r.params.taskId, i.sessionId);
        if (!s)
          throw new Ee(Se.InvalidParams, `Task not found: ${r.params.taskId}`);
        if (Mn(s.status))
          throw new Ee(Se.InvalidParams, `Cannot cancel task in terminal status: ${s.status}`);
        await this._taskStore.updateTaskStatus(r.params.taskId, "cancelled", "Client cancelled task execution.", i.sessionId), this._clearTaskQueue(r.params.taskId);
        const a = await this._taskStore.getTask(r.params.taskId, i.sessionId);
        if (!a)
          throw new Ee(Se.InvalidParams, `Task not found after cancellation: ${r.params.taskId}`);
        return {
          _meta: {},
          ...a
        };
      } catch (s) {
        throw s instanceof Ee ? s : new Ee(Se.InvalidRequest, `Failed to cancel task: ${s instanceof Error ? s.message : String(s)}`);
      }
    }));
  }
  async _oncancel(t) {
    if (!t.params.requestId)
      return;
    this._requestHandlerAbortControllers.get(t.params.requestId)?.abort(t.params.reason);
  }
  _setupTimeout(t, r, i, s, a = !1) {
    this._timeoutInfo.set(t, {
      timeoutId: setTimeout(s, r),
      startTime: Date.now(),
      timeout: r,
      maxTotalTimeout: i,
      resetTimeoutOnProgress: a,
      onTimeout: s
    });
  }
  _resetTimeout(t) {
    const r = this._timeoutInfo.get(t);
    if (!r)
      return !1;
    const i = Date.now() - r.startTime;
    if (r.maxTotalTimeout && i >= r.maxTotalTimeout)
      throw this._timeoutInfo.delete(t), Ee.fromError(Se.RequestTimeout, "Maximum total timeout exceeded", {
        maxTotalTimeout: r.maxTotalTimeout,
        totalElapsed: i
      });
    return clearTimeout(r.timeoutId), r.timeoutId = setTimeout(r.onTimeout, r.timeout), !0;
  }
  _cleanupTimeout(t) {
    const r = this._timeoutInfo.get(t);
    r && (clearTimeout(r.timeoutId), this._timeoutInfo.delete(t));
  }
  /**
   * Attaches to the given transport, starts it, and starts listening for messages.
   *
   * The Protocol object assumes ownership of the Transport, replacing any callbacks that have already been set, and expects that it is the only user of the Transport instance going forward.
   */
  async connect(t) {
    if (this._transport)
      throw new Error("Already connected to a transport. Call close() before connecting to a new transport, or use a separate Protocol instance per connection.");
    this._transport = t;
    const r = this.transport?.onclose;
    this._transport.onclose = () => {
      r?.(), this._onclose();
    };
    const i = this.transport?.onerror;
    this._transport.onerror = (a) => {
      i?.(a), this._onerror(a);
    };
    const s = this._transport?.onmessage;
    this._transport.onmessage = (a, c) => {
      s?.(a, c), Ki(a) || a1(a) ? this._onresponse(a) : Du(a) ? this._onrequest(a, c) : s1(a) ? this._onnotification(a) : this._onerror(new Error(`Unknown message type: ${JSON.stringify(a)}`));
    }, await this._transport.start();
  }
  _onclose() {
    const t = this._responseHandlers;
    this._responseHandlers = /* @__PURE__ */ new Map(), this._progressHandlers.clear(), this._taskProgressTokens.clear(), this._pendingDebouncedNotifications.clear();
    for (const i of this._timeoutInfo.values())
      clearTimeout(i.timeoutId);
    this._timeoutInfo.clear();
    for (const i of this._requestHandlerAbortControllers.values())
      i.abort();
    this._requestHandlerAbortControllers.clear();
    const r = Ee.fromError(Se.ConnectionClosed, "Connection closed");
    this._transport = void 0, this.onclose?.();
    for (const i of t.values())
      i(r);
  }
  _onerror(t) {
    this.onerror?.(t);
  }
  _onnotification(t) {
    const r = this._notificationHandlers.get(t.method) ?? this.fallbackNotificationHandler;
    r !== void 0 && Promise.resolve().then(() => r(t)).catch((i) => this._onerror(new Error(`Uncaught error in notification handler: ${i}`)));
  }
  _onrequest(t, r) {
    const i = this._requestHandlers.get(t.method) ?? this.fallbackRequestHandler, s = this._transport, a = t.params?._meta?.[jn]?.taskId;
    if (i === void 0) {
      const h = {
        jsonrpc: "2.0",
        id: t.id,
        error: {
          code: Se.MethodNotFound,
          message: "Method not found"
        }
      };
      a && this._taskMessageQueue ? this._enqueueTaskMessage(a, {
        type: "error",
        message: h,
        timestamp: Date.now()
      }, s?.sessionId).catch((y) => this._onerror(new Error(`Failed to enqueue error response: ${y}`))) : s?.send(h).catch((y) => this._onerror(new Error(`Failed to send an error response: ${y}`)));
      return;
    }
    const c = new AbortController();
    this._requestHandlerAbortControllers.set(t.id, c);
    const l = o1(t.params) ? t.params.task : void 0, d = this._taskStore ? this.requestTaskStore(t, s?.sessionId) : void 0, m = {
      signal: c.signal,
      sessionId: s?.sessionId,
      _meta: t.params?._meta,
      sendNotification: async (h) => {
        if (c.signal.aborted)
          return;
        const y = { relatedRequestId: t.id };
        a && (y.relatedTask = { taskId: a }), await this.notification(h, y);
      },
      sendRequest: async (h, y, g) => {
        if (c.signal.aborted)
          throw new Ee(Se.ConnectionClosed, "Request was cancelled");
        const v = { ...g, relatedRequestId: t.id };
        a && !v.relatedTask && (v.relatedTask = { taskId: a });
        const C = v.relatedTask?.taskId ?? a;
        return C && d && await d.updateTaskStatus(C, "input_required"), await this.request(h, y, v);
      },
      authInfo: r?.authInfo,
      requestId: t.id,
      requestInfo: r?.requestInfo,
      taskId: a,
      taskStore: d,
      taskRequestedTtl: l?.ttl,
      closeSSEStream: r?.closeSSEStream,
      closeStandaloneSSEStream: r?.closeStandaloneSSEStream
    };
    Promise.resolve().then(() => {
      l && this.assertTaskHandlerCapability(t.method);
    }).then(() => i(t, m)).then(async (h) => {
      if (c.signal.aborted)
        return;
      const y = {
        result: h,
        jsonrpc: "2.0",
        id: t.id
      };
      a && this._taskMessageQueue ? await this._enqueueTaskMessage(a, {
        type: "response",
        message: y,
        timestamp: Date.now()
      }, s?.sessionId) : await s?.send(y);
    }, async (h) => {
      if (c.signal.aborted)
        return;
      const y = {
        jsonrpc: "2.0",
        id: t.id,
        error: {
          code: Number.isSafeInteger(h.code) ? h.code : Se.InternalError,
          message: h.message ?? "Internal error",
          ...h.data !== void 0 && { data: h.data }
        }
      };
      a && this._taskMessageQueue ? await this._enqueueTaskMessage(a, {
        type: "error",
        message: y,
        timestamp: Date.now()
      }, s?.sessionId) : await s?.send(y);
    }).catch((h) => this._onerror(new Error(`Failed to send response: ${h}`))).finally(() => {
      this._requestHandlerAbortControllers.get(t.id) === c && this._requestHandlerAbortControllers.delete(t.id);
    });
  }
  _onprogress(t) {
    const { progressToken: r, ...i } = t.params, s = Number(r), a = this._progressHandlers.get(s);
    if (!a) {
      this._onerror(new Error(`Received a progress notification for an unknown token: ${JSON.stringify(t)}`));
      return;
    }
    const c = this._responseHandlers.get(s), l = this._timeoutInfo.get(s);
    if (l && c && l.resetTimeoutOnProgress)
      try {
        this._resetTimeout(s);
      } catch (d) {
        this._responseHandlers.delete(s), this._progressHandlers.delete(s), this._cleanupTimeout(s), c(d);
        return;
      }
    a(i);
  }
  _onresponse(t) {
    const r = Number(t.id), i = this._requestResolvers.get(r);
    if (i) {
      if (this._requestResolvers.delete(r), Ki(t))
        i(t);
      else {
        const c = new Ee(t.error.code, t.error.message, t.error.data);
        i(c);
      }
      return;
    }
    const s = this._responseHandlers.get(r);
    if (s === void 0) {
      this._onerror(new Error(`Received a response for an unknown message ID: ${JSON.stringify(t)}`));
      return;
    }
    this._responseHandlers.delete(r), this._cleanupTimeout(r);
    let a = !1;
    if (Ki(t) && t.result && typeof t.result == "object") {
      const c = t.result;
      if (c.task && typeof c.task == "object") {
        const l = c.task;
        typeof l.taskId == "string" && (a = !0, this._taskProgressTokens.set(l.taskId, r));
      }
    }
    if (a || this._progressHandlers.delete(r), Ki(t))
      s(t);
    else {
      const c = Ee.fromError(t.error.code, t.error.message, t.error.data);
      s(c);
    }
  }
  get transport() {
    return this._transport;
  }
  /**
   * Closes the connection.
   */
  async close() {
    await this._transport?.close();
  }
  /**
   * Sends a request and returns an AsyncGenerator that yields response messages.
   * The generator is guaranteed to end with either a 'result' or 'error' message.
   *
   * @example
   * ```typescript
   * const stream = protocol.requestStream(request, resultSchema, options);
   * for await (const message of stream) {
   *   switch (message.type) {
   *     case 'taskCreated':
   *       console.log('Task created:', message.task.taskId);
   *       break;
   *     case 'taskStatus':
   *       console.log('Task status:', message.task.status);
   *       break;
   *     case 'result':
   *       console.log('Final result:', message.result);
   *       break;
   *     case 'error':
   *       console.error('Error:', message.error);
   *       break;
   *   }
   * }
   * ```
   *
   * @experimental Use `client.experimental.tasks.requestStream()` to access this method.
   */
  async *requestStream(t, r, i) {
    const { task: s } = i ?? {};
    if (!s) {
      try {
        yield { type: "result", result: await this.request(t, r, i) };
      } catch (c) {
        yield {
          type: "error",
          error: c instanceof Ee ? c : new Ee(Se.InternalError, String(c))
        };
      }
      return;
    }
    let a;
    try {
      const c = await this.request(t, Qi, i);
      if (c.task)
        a = c.task.taskId, yield { type: "taskCreated", task: c.task };
      else
        throw new Ee(Se.InternalError, "Task creation did not return a task");
      for (; ; ) {
        const l = await this.getTask({ taskId: a }, i);
        if (yield { type: "taskStatus", task: l }, Mn(l.status)) {
          l.status === "completed" ? yield { type: "result", result: await this.getTaskResult({ taskId: a }, r, i) } : l.status === "failed" ? yield {
            type: "error",
            error: new Ee(Se.InternalError, `Task ${a} failed`)
          } : l.status === "cancelled" && (yield {
            type: "error",
            error: new Ee(Se.InternalError, `Task ${a} was cancelled`)
          });
          return;
        }
        if (l.status === "input_required") {
          yield { type: "result", result: await this.getTaskResult({ taskId: a }, r, i) };
          return;
        }
        const d = l.pollInterval ?? this._options?.defaultTaskPollInterval ?? 1e3;
        await new Promise((m) => setTimeout(m, d)), i?.signal?.throwIfAborted();
      }
    } catch (c) {
      yield {
        type: "error",
        error: c instanceof Ee ? c : new Ee(Se.InternalError, String(c))
      };
    }
  }
  /**
   * Sends a request and waits for a response.
   *
   * Do not use this method to emit notifications! Use notification() instead.
   */
  request(t, r, i) {
    const { relatedRequestId: s, resumptionToken: a, onresumptiontoken: c, task: l, relatedTask: d } = i ?? {};
    return new Promise((m, h) => {
      const y = (f) => {
        h(f);
      };
      if (!this._transport) {
        y(new Error("Not connected"));
        return;
      }
      if (this._options?.enforceStrictCapabilities === !0)
        try {
          this.assertCapabilityForMethod(t.method), l && this.assertTaskCapability(t.method);
        } catch (f) {
          y(f);
          return;
        }
      i?.signal?.throwIfAborted();
      const g = this._requestMessageId++, v = {
        ...t,
        jsonrpc: "2.0",
        id: g
      };
      i?.onprogress && (this._progressHandlers.set(g, i.onprogress), v.params = {
        ...t.params,
        _meta: {
          ...t.params?._meta || {},
          progressToken: g
        }
      }), l && (v.params = {
        ...v.params,
        task: l
      }), d && (v.params = {
        ...v.params,
        _meta: {
          ...v.params?._meta || {},
          [jn]: d
        }
      });
      const C = (f) => {
        this._responseHandlers.delete(g), this._progressHandlers.delete(g), this._cleanupTimeout(g), this._transport?.send({
          jsonrpc: "2.0",
          method: "notifications/cancelled",
          params: {
            requestId: g,
            reason: String(f)
          }
        }, { relatedRequestId: s, resumptionToken: a, onresumptiontoken: c }).catch((b) => this._onerror(new Error(`Failed to send cancellation: ${b}`)));
        const _ = f instanceof Ee ? f : new Ee(Se.RequestTimeout, String(f));
        h(_);
      };
      this._responseHandlers.set(g, (f) => {
        if (!i?.signal?.aborted) {
          if (f instanceof Error)
            return h(f);
          try {
            const _ = wn(r, f.result);
            _.success ? m(_.data) : h(_.error);
          } catch (_) {
            h(_);
          }
        }
      }), i?.signal?.addEventListener("abort", () => {
        C(i?.signal?.reason);
      });
      const P = i?.timeout ?? kD, S = () => C(Ee.fromError(Se.RequestTimeout, "Request timed out", { timeout: P }));
      this._setupTimeout(g, P, i?.maxTotalTimeout, S, i?.resetTimeoutOnProgress ?? !1);
      const w = d?.taskId;
      if (w) {
        const f = (_) => {
          const b = this._responseHandlers.get(g);
          b ? b(_) : this._onerror(new Error(`Response handler missing for side-channeled request ${g}`));
        };
        this._requestResolvers.set(g, f), this._enqueueTaskMessage(w, {
          type: "request",
          message: v,
          timestamp: Date.now()
        }).catch((_) => {
          this._cleanupTimeout(g), h(_);
        });
      } else
        this._transport.send(v, { relatedRequestId: s, resumptionToken: a, onresumptiontoken: c }).catch((f) => {
          this._cleanupTimeout(g), h(f);
        });
    });
  }
  /**
   * Gets the current status of a task.
   *
   * @experimental Use `client.experimental.tasks.getTask()` to access this method.
   */
  async getTask(t, r) {
    return this.request({ method: "tasks/get", params: t }, dl, r);
  }
  /**
   * Retrieves the result of a completed task.
   *
   * @experimental Use `client.experimental.tasks.getTaskResult()` to access this method.
   */
  async getTaskResult(t, r, i) {
    return this.request({ method: "tasks/result", params: t }, r, i);
  }
  /**
   * Lists tasks, optionally starting from a pagination cursor.
   *
   * @experimental Use `client.experimental.tasks.listTasks()` to access this method.
   */
  async listTasks(t, r) {
    return this.request({ method: "tasks/list", params: t }, pl, r);
  }
  /**
   * Cancels a specific task.
   *
   * @experimental Use `client.experimental.tasks.cancelTask()` to access this method.
   */
  async cancelTask(t, r) {
    return this.request({ method: "tasks/cancel", params: t }, S1, r);
  }
  /**
   * Emits a notification, which is a one-way message that does not expect a response.
   */
  async notification(t, r) {
    if (!this._transport)
      throw new Error("Not connected");
    this.assertNotificationCapability(t.method);
    const i = r?.relatedTask?.taskId;
    if (i) {
      const l = {
        ...t,
        jsonrpc: "2.0",
        params: {
          ...t.params,
          _meta: {
            ...t.params?._meta || {},
            [jn]: r.relatedTask
          }
        }
      };
      await this._enqueueTaskMessage(i, {
        type: "notification",
        message: l,
        timestamp: Date.now()
      });
      return;
    }
    if ((this._options?.debouncedNotificationMethods ?? []).includes(t.method) && !t.params && !r?.relatedRequestId && !r?.relatedTask) {
      if (this._pendingDebouncedNotifications.has(t.method))
        return;
      this._pendingDebouncedNotifications.add(t.method), Promise.resolve().then(() => {
        if (this._pendingDebouncedNotifications.delete(t.method), !this._transport)
          return;
        let l = {
          ...t,
          jsonrpc: "2.0"
        };
        r?.relatedTask && (l = {
          ...l,
          params: {
            ...l.params,
            _meta: {
              ...l.params?._meta || {},
              [jn]: r.relatedTask
            }
          }
        }), this._transport?.send(l, r).catch((d) => this._onerror(d));
      });
      return;
    }
    let c = {
      ...t,
      jsonrpc: "2.0"
    };
    r?.relatedTask && (c = {
      ...c,
      params: {
        ...c.params,
        _meta: {
          ...c.params?._meta || {},
          [jn]: r.relatedTask
        }
      }
    }), await this._transport.send(c, r);
  }
  /**
   * Registers a handler to invoke when this protocol object receives a request with the given method.
   *
   * Note that this will replace any previous request handler for the same method.
   */
  setRequestHandler(t, r) {
    const i = xh(t);
    this.assertRequestHandlerCapability(i), this._requestHandlers.set(i, (s, a) => {
      const c = Nh(t, s);
      return Promise.resolve(r(c, a));
    });
  }
  /**
   * Removes the request handler for the given method.
   */
  removeRequestHandler(t) {
    this._requestHandlers.delete(t);
  }
  /**
   * Asserts that a request handler has not already been set for the given method, in preparation for a new one being automatically installed.
   */
  assertCanSetRequestHandler(t) {
    if (this._requestHandlers.has(t))
      throw new Error(`A request handler for ${t} already exists, which would be overridden`);
  }
  /**
   * Registers a handler to invoke when this protocol object receives a notification with the given method.
   *
   * Note that this will replace any previous notification handler for the same method.
   */
  setNotificationHandler(t, r) {
    const i = xh(t);
    this._notificationHandlers.set(i, (s) => {
      const a = Nh(t, s);
      return Promise.resolve(r(a));
    });
  }
  /**
   * Removes the notification handler for the given method.
   */
  removeNotificationHandler(t) {
    this._notificationHandlers.delete(t);
  }
  /**
   * Cleans up the progress handler associated with a task.
   * This should be called when a task reaches a terminal status.
   */
  _cleanupTaskProgressHandler(t) {
    const r = this._taskProgressTokens.get(t);
    r !== void 0 && (this._progressHandlers.delete(r), this._taskProgressTokens.delete(t));
  }
  /**
   * Enqueues a task-related message for side-channel delivery via tasks/result.
   * @param taskId The task ID to associate the message with
   * @param message The message to enqueue
   * @param sessionId Optional session ID for binding the operation to a specific session
   * @throws Error if taskStore is not configured or if enqueue fails (e.g., queue overflow)
   *
   * Note: If enqueue fails, it's the TaskMessageQueue implementation's responsibility to handle
   * the error appropriately (e.g., by failing the task, logging, etc.). The Protocol layer
   * simply propagates the error.
   */
  async _enqueueTaskMessage(t, r, i) {
    if (!this._taskStore || !this._taskMessageQueue)
      throw new Error("Cannot enqueue task message: taskStore and taskMessageQueue are not configured");
    const s = this._options?.maxTaskQueueSize;
    await this._taskMessageQueue.enqueue(t, r, i, s);
  }
  /**
   * Clears the message queue for a task and rejects any pending request resolvers.
   * @param taskId The task ID whose queue should be cleared
   * @param sessionId Optional session ID for binding the operation to a specific session
   */
  async _clearTaskQueue(t, r) {
    if (this._taskMessageQueue) {
      const i = await this._taskMessageQueue.dequeueAll(t, r);
      for (const s of i)
        if (s.type === "request" && Du(s.message)) {
          const a = s.message.id, c = this._requestResolvers.get(a);
          c ? (c(new Ee(Se.InternalError, "Task cancelled or completed")), this._requestResolvers.delete(a)) : this._onerror(new Error(`Resolver missing for request ${a} during task ${t} cleanup`));
        }
    }
  }
  /**
   * Waits for a task update (new messages or status change) with abort signal support.
   * Uses polling to check for updates at the task's configured poll interval.
   * @param taskId The task ID to wait for
   * @param signal Abort signal to cancel the wait
   * @returns Promise that resolves when an update occurs or rejects if aborted
   */
  async _waitForTaskUpdate(t, r) {
    let i = this._options?.defaultTaskPollInterval ?? 1e3;
    try {
      const s = await this._taskStore?.getTask(t);
      s?.pollInterval && (i = s.pollInterval);
    } catch {
    }
    return new Promise((s, a) => {
      if (r.aborted) {
        a(new Ee(Se.InvalidRequest, "Request cancelled"));
        return;
      }
      const c = setTimeout(s, i);
      r.addEventListener("abort", () => {
        clearTimeout(c), a(new Ee(Se.InvalidRequest, "Request cancelled"));
      }, { once: !0 });
    });
  }
  requestTaskStore(t, r) {
    const i = this._taskStore;
    if (!i)
      throw new Error("No task store configured");
    return {
      createTask: async (s) => {
        if (!t)
          throw new Error("No request provided");
        return await i.createTask(s, t.id, {
          method: t.method,
          params: t.params
        }, r);
      },
      getTask: async (s) => {
        const a = await i.getTask(s, r);
        if (!a)
          throw new Ee(Se.InvalidParams, "Failed to retrieve task: Task not found");
        return a;
      },
      storeTaskResult: async (s, a, c) => {
        await i.storeTaskResult(s, a, c, r);
        const l = await i.getTask(s, r);
        if (l) {
          const d = Js.parse({
            method: "notifications/tasks/status",
            params: l
          });
          await this.notification(d), Mn(l.status) && this._cleanupTaskProgressHandler(s);
        }
      },
      getTaskResult: (s) => i.getTaskResult(s, r),
      updateTaskStatus: async (s, a, c) => {
        const l = await i.getTask(s, r);
        if (!l)
          throw new Ee(Se.InvalidParams, `Task "${s}" not found - it may have been cleaned up`);
        if (Mn(l.status))
          throw new Ee(Se.InvalidParams, `Cannot update task "${s}" from terminal status "${l.status}" to "${a}". Terminal states (completed, failed, cancelled) cannot transition to other states.`);
        await i.updateTaskStatus(s, a, c, r);
        const d = await i.getTask(s, r);
        if (d) {
          const m = Js.parse({
            method: "notifications/tasks/status",
            params: d
          });
          await this.notification(m), Mn(d.status) && this._cleanupTaskProgressHandler(s);
        }
      },
      listTasks: (s) => i.listTasks(s, r)
    };
  }
}
function kh(e) {
  return e !== null && typeof e == "object" && !Array.isArray(e);
}
function MD(e, t) {
  const r = { ...e };
  for (const i in t) {
    const s = i, a = t[s];
    if (a === void 0)
      continue;
    const c = r[s];
    kh(c) && kh(a) ? r[s] = { ...c, ...a } : r[s] = a;
  }
  return r;
}
var rs = typeof globalThis < "u" ? globalThis : typeof window < "u" ? window : typeof global < "u" ? global : typeof self < "u" ? self : {};
function Il(e) {
  return e && e.__esModule && Object.prototype.hasOwnProperty.call(e, "default") ? e.default : e;
}
function bl(e) {
  if (Object.prototype.hasOwnProperty.call(e, "__esModule")) return e;
  var t = e.default;
  if (typeof t == "function") {
    var r = function i() {
      return this instanceof i ? Reflect.construct(t, arguments, this.constructor) : t.apply(this, arguments);
    };
    r.prototype = t.prototype;
  } else r = {};
  return Object.defineProperty(r, "__esModule", { value: !0 }), Object.keys(e).forEach(function(i) {
    var s = Object.getOwnPropertyDescriptor(e, i);
    Object.defineProperty(r, i, s.get ? s : {
      enumerable: !0,
      get: function() {
        return e[i];
      }
    });
  }), r;
}
var ns = { exports: {} }, Vc = {}, Yr = {}, Ln = {}, Gc = {}, Kc = {}, Zc = {}, $h;
function Qs() {
  return $h || ($h = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.regexpCode = e.getEsmExportName = e.getProperty = e.safeStringify = e.stringify = e.strConcat = e.addCodeArg = e.str = e._ = e.nil = e._Code = e.Name = e.IDENTIFIER = e._CodeOrName = void 0;
    class t {
    }
    e._CodeOrName = t, e.IDENTIFIER = /^[a-z$_][a-z$_0-9]*$/i;
    class r extends t {
      constructor(f) {
        if (super(), !e.IDENTIFIER.test(f))
          throw new Error("CodeGen: name must be a valid identifier");
        this.str = f;
      }
      toString() {
        return this.str;
      }
      emptyStr() {
        return !1;
      }
      get names() {
        return { [this.str]: 1 };
      }
    }
    e.Name = r;
    class i extends t {
      constructor(f) {
        super(), this._items = typeof f == "string" ? [f] : f;
      }
      toString() {
        return this.str;
      }
      emptyStr() {
        if (this._items.length > 1)
          return !1;
        const f = this._items[0];
        return f === "" || f === '""';
      }
      get str() {
        var f;
        return (f = this._str) !== null && f !== void 0 ? f : this._str = this._items.reduce((_, b) => `${_}${b}`, "");
      }
      get names() {
        var f;
        return (f = this._names) !== null && f !== void 0 ? f : this._names = this._items.reduce((_, b) => (b instanceof r && (_[b.str] = (_[b.str] || 0) + 1), _), {});
      }
    }
    e._Code = i, e.nil = new i("");
    function s(w, ...f) {
      const _ = [w[0]];
      let b = 0;
      for (; b < f.length; )
        l(_, f[b]), _.push(w[++b]);
      return new i(_);
    }
    e._ = s;
    const a = new i("+");
    function c(w, ...f) {
      const _ = [v(w[0])];
      let b = 0;
      for (; b < f.length; )
        _.push(a), l(_, f[b]), _.push(a, v(w[++b]));
      return d(_), new i(_);
    }
    e.str = c;
    function l(w, f) {
      f instanceof i ? w.push(...f._items) : f instanceof r ? w.push(f) : w.push(y(f));
    }
    e.addCodeArg = l;
    function d(w) {
      let f = 1;
      for (; f < w.length - 1; ) {
        if (w[f] === a) {
          const _ = m(w[f - 1], w[f + 1]);
          if (_ !== void 0) {
            w.splice(f - 1, 3, _);
            continue;
          }
          w[f++] = "+";
        }
        f++;
      }
    }
    function m(w, f) {
      if (f === '""')
        return w;
      if (w === '""')
        return f;
      if (typeof w == "string")
        return f instanceof r || w[w.length - 1] !== '"' ? void 0 : typeof f != "string" ? `${w.slice(0, -1)}${f}"` : f[0] === '"' ? w.slice(0, -1) + f.slice(1) : void 0;
      if (typeof f == "string" && f[0] === '"' && !(w instanceof r))
        return `"${w}${f.slice(1)}`;
    }
    function h(w, f) {
      return f.emptyStr() ? w : w.emptyStr() ? f : c`${w}${f}`;
    }
    e.strConcat = h;
    function y(w) {
      return typeof w == "number" || typeof w == "boolean" || w === null ? w : v(Array.isArray(w) ? w.join(",") : w);
    }
    function g(w) {
      return new i(v(w));
    }
    e.stringify = g;
    function v(w) {
      return JSON.stringify(w).replace(/\u2028/g, "\\u2028").replace(/\u2029/g, "\\u2029");
    }
    e.safeStringify = v;
    function C(w) {
      return typeof w == "string" && e.IDENTIFIER.test(w) ? new i(`.${w}`) : s`[${w}]`;
    }
    e.getProperty = C;
    function P(w) {
      if (typeof w == "string" && e.IDENTIFIER.test(w))
        return new i(`${w}`);
      throw new Error(`CodeGen: invalid export name: ${w}, use explicit $id name mapping`);
    }
    e.getEsmExportName = P;
    function S(w) {
      return new i(w.toString());
    }
    e.regexpCode = S;
  })(Zc)), Zc;
}
var Yc = {}, Mh;
function Lh() {
  return Mh || (Mh = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.ValueScope = e.ValueScopeName = e.Scope = e.varKinds = e.UsedValueState = void 0;
    const t = /* @__PURE__ */ Qs();
    class r extends Error {
      constructor(m) {
        super(`CodeGen: "code" for ${m} not defined`), this.value = m.value;
      }
    }
    var i;
    (function(d) {
      d[d.Started = 0] = "Started", d[d.Completed = 1] = "Completed";
    })(i || (e.UsedValueState = i = {})), e.varKinds = {
      const: new t.Name("const"),
      let: new t.Name("let"),
      var: new t.Name("var")
    };
    class s {
      constructor({ prefixes: m, parent: h } = {}) {
        this._names = {}, this._prefixes = m, this._parent = h;
      }
      toName(m) {
        return m instanceof t.Name ? m : this.name(m);
      }
      name(m) {
        return new t.Name(this._newName(m));
      }
      _newName(m) {
        const h = this._names[m] || this._nameGroup(m);
        return `${m}${h.index++}`;
      }
      _nameGroup(m) {
        var h, y;
        if (!((y = (h = this._parent) === null || h === void 0 ? void 0 : h._prefixes) === null || y === void 0) && y.has(m) || this._prefixes && !this._prefixes.has(m))
          throw new Error(`CodeGen: prefix "${m}" is not allowed in this scope`);
        return this._names[m] = { prefix: m, index: 0 };
      }
    }
    e.Scope = s;
    class a extends t.Name {
      constructor(m, h) {
        super(h), this.prefix = m;
      }
      setValue(m, { property: h, itemIndex: y }) {
        this.value = m, this.scopePath = (0, t._)`.${new t.Name(h)}[${y}]`;
      }
    }
    e.ValueScopeName = a;
    const c = (0, t._)`\n`;
    class l extends s {
      constructor(m) {
        super(m), this._values = {}, this._scope = m.scope, this.opts = { ...m, _n: m.lines ? c : t.nil };
      }
      get() {
        return this._scope;
      }
      name(m) {
        return new a(m, this._newName(m));
      }
      value(m, h) {
        var y;
        if (h.ref === void 0)
          throw new Error("CodeGen: ref must be passed in value");
        const g = this.toName(m), { prefix: v } = g, C = (y = h.key) !== null && y !== void 0 ? y : h.ref;
        let P = this._values[v];
        if (P) {
          const f = P.get(C);
          if (f)
            return f;
        } else
          P = this._values[v] = /* @__PURE__ */ new Map();
        P.set(C, g);
        const S = this._scope[v] || (this._scope[v] = []), w = S.length;
        return S[w] = h.ref, g.setValue(h, { property: v, itemIndex: w }), g;
      }
      getValue(m, h) {
        const y = this._values[m];
        if (y)
          return y.get(h);
      }
      scopeRefs(m, h = this._values) {
        return this._reduceValues(h, (y) => {
          if (y.scopePath === void 0)
            throw new Error(`CodeGen: name "${y}" has no value`);
          return (0, t._)`${m}${y.scopePath}`;
        });
      }
      scopeCode(m = this._values, h, y) {
        return this._reduceValues(m, (g) => {
          if (g.value === void 0)
            throw new Error(`CodeGen: name "${g}" has no value`);
          return g.value.code;
        }, h, y);
      }
      _reduceValues(m, h, y = {}, g) {
        let v = t.nil;
        for (const C in m) {
          const P = m[C];
          if (!P)
            continue;
          const S = y[C] = y[C] || /* @__PURE__ */ new Map();
          P.forEach((w) => {
            if (S.has(w))
              return;
            S.set(w, i.Started);
            let f = h(w);
            if (f) {
              const _ = this.opts.es5 ? e.varKinds.var : e.varKinds.const;
              v = (0, t._)`${v}${_} ${w} = ${f};${this.opts._n}`;
            } else if (f = g?.(w))
              v = (0, t._)`${v}${f}${this.opts._n}`;
            else
              throw new r(w);
            S.set(w, i.Completed);
          });
        }
        return v;
      }
    }
    e.ValueScope = l;
  })(Yc)), Yc;
}
var Fh;
function xe() {
  return Fh || (Fh = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.or = e.and = e.not = e.CodeGen = e.operators = e.varKinds = e.ValueScopeName = e.ValueScope = e.Scope = e.Name = e.regexpCode = e.stringify = e.getProperty = e.nil = e.strConcat = e.str = e._ = void 0;
    const t = /* @__PURE__ */ Qs(), r = /* @__PURE__ */ Lh();
    var i = /* @__PURE__ */ Qs();
    Object.defineProperty(e, "_", { enumerable: !0, get: function() {
      return i._;
    } }), Object.defineProperty(e, "str", { enumerable: !0, get: function() {
      return i.str;
    } }), Object.defineProperty(e, "strConcat", { enumerable: !0, get: function() {
      return i.strConcat;
    } }), Object.defineProperty(e, "nil", { enumerable: !0, get: function() {
      return i.nil;
    } }), Object.defineProperty(e, "getProperty", { enumerable: !0, get: function() {
      return i.getProperty;
    } }), Object.defineProperty(e, "stringify", { enumerable: !0, get: function() {
      return i.stringify;
    } }), Object.defineProperty(e, "regexpCode", { enumerable: !0, get: function() {
      return i.regexpCode;
    } }), Object.defineProperty(e, "Name", { enumerable: !0, get: function() {
      return i.Name;
    } });
    var s = /* @__PURE__ */ Lh();
    Object.defineProperty(e, "Scope", { enumerable: !0, get: function() {
      return s.Scope;
    } }), Object.defineProperty(e, "ValueScope", { enumerable: !0, get: function() {
      return s.ValueScope;
    } }), Object.defineProperty(e, "ValueScopeName", { enumerable: !0, get: function() {
      return s.ValueScopeName;
    } }), Object.defineProperty(e, "varKinds", { enumerable: !0, get: function() {
      return s.varKinds;
    } }), e.operators = {
      GT: new t._Code(">"),
      GTE: new t._Code(">="),
      LT: new t._Code("<"),
      LTE: new t._Code("<="),
      EQ: new t._Code("==="),
      NEQ: new t._Code("!=="),
      NOT: new t._Code("!"),
      OR: new t._Code("||"),
      AND: new t._Code("&&"),
      ADD: new t._Code("+")
    };
    class a {
      optimizeNodes() {
        return this;
      }
      optimizeNames(D, N) {
        return this;
      }
    }
    class c extends a {
      constructor(D, N, B) {
        super(), this.varKind = D, this.name = N, this.rhs = B;
      }
      render({ es5: D, _n: N }) {
        const B = D ? r.varKinds.var : this.varKind, de = this.rhs === void 0 ? "" : ` = ${this.rhs}`;
        return `${B} ${this.name}${de};` + N;
      }
      optimizeNames(D, N) {
        if (D[this.name.str])
          return this.rhs && (this.rhs = se(this.rhs, D, N)), this;
      }
      get names() {
        return this.rhs instanceof t._CodeOrName ? this.rhs.names : {};
      }
    }
    class l extends a {
      constructor(D, N, B) {
        super(), this.lhs = D, this.rhs = N, this.sideEffects = B;
      }
      render({ _n: D }) {
        return `${this.lhs} = ${this.rhs};` + D;
      }
      optimizeNames(D, N) {
        if (!(this.lhs instanceof t.Name && !D[this.lhs.str] && !this.sideEffects))
          return this.rhs = se(this.rhs, D, N), this;
      }
      get names() {
        const D = this.lhs instanceof t.Name ? {} : { ...this.lhs.names };
        return ie(D, this.rhs);
      }
    }
    class d extends l {
      constructor(D, N, B, de) {
        super(D, B, de), this.op = N;
      }
      render({ _n: D }) {
        return `${this.lhs} ${this.op}= ${this.rhs};` + D;
      }
    }
    class m extends a {
      constructor(D) {
        super(), this.label = D, this.names = {};
      }
      render({ _n: D }) {
        return `${this.label}:` + D;
      }
    }
    class h extends a {
      constructor(D) {
        super(), this.label = D, this.names = {};
      }
      render({ _n: D }) {
        return `break${this.label ? ` ${this.label}` : ""};` + D;
      }
    }
    class y extends a {
      constructor(D) {
        super(), this.error = D;
      }
      render({ _n: D }) {
        return `throw ${this.error};` + D;
      }
      get names() {
        return this.error.names;
      }
    }
    class g extends a {
      constructor(D) {
        super(), this.code = D;
      }
      render({ _n: D }) {
        return `${this.code};` + D;
      }
      optimizeNodes() {
        return `${this.code}` ? this : void 0;
      }
      optimizeNames(D, N) {
        return this.code = se(this.code, D, N), this;
      }
      get names() {
        return this.code instanceof t._CodeOrName ? this.code.names : {};
      }
    }
    class v extends a {
      constructor(D = []) {
        super(), this.nodes = D;
      }
      render(D) {
        return this.nodes.reduce((N, B) => N + B.render(D), "");
      }
      optimizeNodes() {
        const { nodes: D } = this;
        let N = D.length;
        for (; N--; ) {
          const B = D[N].optimizeNodes();
          Array.isArray(B) ? D.splice(N, 1, ...B) : B ? D[N] = B : D.splice(N, 1);
        }
        return D.length > 0 ? this : void 0;
      }
      optimizeNames(D, N) {
        const { nodes: B } = this;
        let de = B.length;
        for (; de--; ) {
          const me = B[de];
          me.optimizeNames(D, N) || (_e(D, me.names), B.splice(de, 1));
        }
        return B.length > 0 ? this : void 0;
      }
      get names() {
        return this.nodes.reduce((D, N) => re(D, N.names), {});
      }
    }
    class C extends v {
      render(D) {
        return "{" + D._n + super.render(D) + "}" + D._n;
      }
    }
    class P extends v {
    }
    class S extends C {
    }
    S.kind = "else";
    class w extends C {
      constructor(D, N) {
        super(N), this.condition = D;
      }
      render(D) {
        let N = `if(${this.condition})` + super.render(D);
        return this.else && (N += "else " + this.else.render(D)), N;
      }
      optimizeNodes() {
        super.optimizeNodes();
        const D = this.condition;
        if (D === !0)
          return this.nodes;
        let N = this.else;
        if (N) {
          const B = N.optimizeNodes();
          N = this.else = Array.isArray(B) ? new S(B) : B;
        }
        if (N)
          return D === !1 ? N instanceof w ? N : N.nodes : this.nodes.length ? this : new w(qe(D), N instanceof w ? [N] : N.nodes);
        if (!(D === !1 || !this.nodes.length))
          return this;
      }
      optimizeNames(D, N) {
        var B;
        if (this.else = (B = this.else) === null || B === void 0 ? void 0 : B.optimizeNames(D, N), !!(super.optimizeNames(D, N) || this.else))
          return this.condition = se(this.condition, D, N), this;
      }
      get names() {
        const D = super.names;
        return ie(D, this.condition), this.else && re(D, this.else.names), D;
      }
    }
    w.kind = "if";
    class f extends C {
    }
    f.kind = "for";
    class _ extends f {
      constructor(D) {
        super(), this.iteration = D;
      }
      render(D) {
        return `for(${this.iteration})` + super.render(D);
      }
      optimizeNames(D, N) {
        if (super.optimizeNames(D, N))
          return this.iteration = se(this.iteration, D, N), this;
      }
      get names() {
        return re(super.names, this.iteration.names);
      }
    }
    class b extends f {
      constructor(D, N, B, de) {
        super(), this.varKind = D, this.name = N, this.from = B, this.to = de;
      }
      render(D) {
        const N = D.es5 ? r.varKinds.var : this.varKind, { name: B, from: de, to: me } = this;
        return `for(${N} ${B}=${de}; ${B}<${me}; ${B}++)` + super.render(D);
      }
      get names() {
        const D = ie(super.names, this.from);
        return ie(D, this.to);
      }
    }
    class E extends f {
      constructor(D, N, B, de) {
        super(), this.loop = D, this.varKind = N, this.name = B, this.iterable = de;
      }
      render(D) {
        return `for(${this.varKind} ${this.name} ${this.loop} ${this.iterable})` + super.render(D);
      }
      optimizeNames(D, N) {
        if (super.optimizeNames(D, N))
          return this.iterable = se(this.iterable, D, N), this;
      }
      get names() {
        return re(super.names, this.iterable.names);
      }
    }
    class A extends C {
      constructor(D, N, B) {
        super(), this.name = D, this.args = N, this.async = B;
      }
      render(D) {
        return `${this.async ? "async " : ""}function ${this.name}(${this.args})` + super.render(D);
      }
    }
    A.kind = "func";
    class R extends v {
      render(D) {
        return "return " + super.render(D);
      }
    }
    R.kind = "return";
    class U extends C {
      render(D) {
        let N = "try" + super.render(D);
        return this.catch && (N += this.catch.render(D)), this.finally && (N += this.finally.render(D)), N;
      }
      optimizeNodes() {
        var D, N;
        return super.optimizeNodes(), (D = this.catch) === null || D === void 0 || D.optimizeNodes(), (N = this.finally) === null || N === void 0 || N.optimizeNodes(), this;
      }
      optimizeNames(D, N) {
        var B, de;
        return super.optimizeNames(D, N), (B = this.catch) === null || B === void 0 || B.optimizeNames(D, N), (de = this.finally) === null || de === void 0 || de.optimizeNames(D, N), this;
      }
      get names() {
        const D = super.names;
        return this.catch && re(D, this.catch.names), this.finally && re(D, this.finally.names), D;
      }
    }
    class Y extends C {
      constructor(D) {
        super(), this.error = D;
      }
      render(D) {
        return `catch(${this.error})` + super.render(D);
      }
    }
    Y.kind = "catch";
    class Q extends C {
      render(D) {
        return "finally" + super.render(D);
      }
    }
    Q.kind = "finally";
    class K {
      constructor(D, N = {}) {
        this._values = {}, this._blockStarts = [], this._constants = {}, this.opts = { ...N, _n: N.lines ? `
` : "" }, this._extScope = D, this._scope = new r.Scope({ parent: D }), this._nodes = [new P()];
      }
      toString() {
        return this._root.render(this.opts);
      }
      // returns unique name in the internal scope
      name(D) {
        return this._scope.name(D);
      }
      // reserves unique name in the external scope
      scopeName(D) {
        return this._extScope.name(D);
      }
      // reserves unique name in the external scope and assigns value to it
      scopeValue(D, N) {
        const B = this._extScope.value(D, N);
        return (this._values[B.prefix] || (this._values[B.prefix] = /* @__PURE__ */ new Set())).add(B), B;
      }
      getScopeValue(D, N) {
        return this._extScope.getValue(D, N);
      }
      // return code that assigns values in the external scope to the names that are used internally
      // (same names that were returned by gen.scopeName or gen.scopeValue)
      scopeRefs(D) {
        return this._extScope.scopeRefs(D, this._values);
      }
      scopeCode() {
        return this._extScope.scopeCode(this._values);
      }
      _def(D, N, B, de) {
        const me = this._scope.toName(N);
        return B !== void 0 && de && (this._constants[me.str] = B), this._leafNode(new c(D, me, B)), me;
      }
      // `const` declaration (`var` in es5 mode)
      const(D, N, B) {
        return this._def(r.varKinds.const, D, N, B);
      }
      // `let` declaration with optional assignment (`var` in es5 mode)
      let(D, N, B) {
        return this._def(r.varKinds.let, D, N, B);
      }
      // `var` declaration with optional assignment
      var(D, N, B) {
        return this._def(r.varKinds.var, D, N, B);
      }
      // assignment code
      assign(D, N, B) {
        return this._leafNode(new l(D, N, B));
      }
      // `+=` code
      add(D, N) {
        return this._leafNode(new d(D, e.operators.ADD, N));
      }
      // appends passed SafeExpr to code or executes Block
      code(D) {
        return typeof D == "function" ? D() : D !== t.nil && this._leafNode(new g(D)), this;
      }
      // returns code for object literal for the passed argument list of key-value pairs
      object(...D) {
        const N = ["{"];
        for (const [B, de] of D)
          N.length > 1 && N.push(","), N.push(B), (B !== de || this.opts.es5) && (N.push(":"), (0, t.addCodeArg)(N, de));
        return N.push("}"), new t._Code(N);
      }
      // `if` clause (or statement if `thenBody` and, optionally, `elseBody` are passed)
      if(D, N, B) {
        if (this._blockNode(new w(D)), N && B)
          this.code(N).else().code(B).endIf();
        else if (N)
          this.code(N).endIf();
        else if (B)
          throw new Error('CodeGen: "else" body without "then" body');
        return this;
      }
      // `else if` clause - invalid without `if` or after `else` clauses
      elseIf(D) {
        return this._elseNode(new w(D));
      }
      // `else` clause - only valid after `if` or `else if` clauses
      else() {
        return this._elseNode(new S());
      }
      // end `if` statement (needed if gen.if was used only with condition)
      endIf() {
        return this._endBlockNode(w, S);
      }
      _for(D, N) {
        return this._blockNode(D), N && this.code(N).endFor(), this;
      }
      // a generic `for` clause (or statement if `forBody` is passed)
      for(D, N) {
        return this._for(new _(D), N);
      }
      // `for` statement for a range of values
      forRange(D, N, B, de, me = this.opts.es5 ? r.varKinds.var : r.varKinds.let) {
        const Ne = this._scope.toName(D);
        return this._for(new b(me, Ne, N, B), () => de(Ne));
      }
      // `for-of` statement (in es5 mode replace with a normal for loop)
      forOf(D, N, B, de = r.varKinds.const) {
        const me = this._scope.toName(D);
        if (this.opts.es5) {
          const Ne = N instanceof t.Name ? N : this.var("_arr", N);
          return this.forRange("_i", 0, (0, t._)`${Ne}.length`, (Ae) => {
            this.var(me, (0, t._)`${Ne}[${Ae}]`), B(me);
          });
        }
        return this._for(new E("of", de, me, N), () => B(me));
      }
      // `for-in` statement.
      // With option `ownProperties` replaced with a `for-of` loop for object keys
      forIn(D, N, B, de = this.opts.es5 ? r.varKinds.var : r.varKinds.const) {
        if (this.opts.ownProperties)
          return this.forOf(D, (0, t._)`Object.keys(${N})`, B);
        const me = this._scope.toName(D);
        return this._for(new E("in", de, me, N), () => B(me));
      }
      // end `for` loop
      endFor() {
        return this._endBlockNode(f);
      }
      // `label` statement
      label(D) {
        return this._leafNode(new m(D));
      }
      // `break` statement
      break(D) {
        return this._leafNode(new h(D));
      }
      // `return` statement
      return(D) {
        const N = new R();
        if (this._blockNode(N), this.code(D), N.nodes.length !== 1)
          throw new Error('CodeGen: "return" should have one node');
        return this._endBlockNode(R);
      }
      // `try` statement
      try(D, N, B) {
        if (!N && !B)
          throw new Error('CodeGen: "try" without "catch" and "finally"');
        const de = new U();
        if (this._blockNode(de), this.code(D), N) {
          const me = this.name("e");
          this._currNode = de.catch = new Y(me), N(me);
        }
        return B && (this._currNode = de.finally = new Q(), this.code(B)), this._endBlockNode(Y, Q);
      }
      // `throw` statement
      throw(D) {
        return this._leafNode(new y(D));
      }
      // start self-balancing block
      block(D, N) {
        return this._blockStarts.push(this._nodes.length), D && this.code(D).endBlock(N), this;
      }
      // end the current self-balancing block
      endBlock(D) {
        const N = this._blockStarts.pop();
        if (N === void 0)
          throw new Error("CodeGen: not in self-balancing block");
        const B = this._nodes.length - N;
        if (B < 0 || D !== void 0 && B !== D)
          throw new Error(`CodeGen: wrong number of nodes: ${B} vs ${D} expected`);
        return this._nodes.length = N, this;
      }
      // `function` heading (or definition if funcBody is passed)
      func(D, N = t.nil, B, de) {
        return this._blockNode(new A(D, N, B)), de && this.code(de).endFunc(), this;
      }
      // end function definition
      endFunc() {
        return this._endBlockNode(A);
      }
      optimize(D = 1) {
        for (; D-- > 0; )
          this._root.optimizeNodes(), this._root.optimizeNames(this._root.names, this._constants);
      }
      _leafNode(D) {
        return this._currNode.nodes.push(D), this;
      }
      _blockNode(D) {
        this._currNode.nodes.push(D), this._nodes.push(D);
      }
      _endBlockNode(D, N) {
        const B = this._currNode;
        if (B instanceof D || N && B instanceof N)
          return this._nodes.pop(), this;
        throw new Error(`CodeGen: not in block "${N ? `${D.kind}/${N.kind}` : D.kind}"`);
      }
      _elseNode(D) {
        const N = this._currNode;
        if (!(N instanceof w))
          throw new Error('CodeGen: "else" without "if"');
        return this._currNode = N.else = D, this;
      }
      get _root() {
        return this._nodes[0];
      }
      get _currNode() {
        const D = this._nodes;
        return D[D.length - 1];
      }
      set _currNode(D) {
        const N = this._nodes;
        N[N.length - 1] = D;
      }
    }
    e.CodeGen = K;
    function re(z, D) {
      for (const N in D)
        z[N] = (z[N] || 0) + (D[N] || 0);
      return z;
    }
    function ie(z, D) {
      return D instanceof t._CodeOrName ? re(z, D.names) : z;
    }
    function se(z, D, N) {
      if (z instanceof t.Name)
        return B(z);
      if (!de(z))
        return z;
      return new t._Code(z._items.reduce((me, Ne) => (Ne instanceof t.Name && (Ne = B(Ne)), Ne instanceof t._Code ? me.push(...Ne._items) : me.push(Ne), me), []));
      function B(me) {
        const Ne = N[me.str];
        return Ne === void 0 || D[me.str] !== 1 ? me : (delete D[me.str], Ne);
      }
      function de(me) {
        return me instanceof t._Code && me._items.some((Ne) => Ne instanceof t.Name && D[Ne.str] === 1 && N[Ne.str] !== void 0);
      }
    }
    function _e(z, D) {
      for (const N in D)
        z[N] = (z[N] || 0) - (D[N] || 0);
    }
    function qe(z) {
      return typeof z == "boolean" || typeof z == "number" || z === null ? !z : (0, t._)`!${G(z)}`;
    }
    e.not = qe;
    const Ge = q(e.operators.AND);
    function Pe(...z) {
      return z.reduce(Ge);
    }
    e.and = Pe;
    const ct = q(e.operators.OR);
    function te(...z) {
      return z.reduce(ct);
    }
    e.or = te;
    function q(z) {
      return (D, N) => D === t.nil ? N : N === t.nil ? D : (0, t._)`${G(D)} ${z} ${G(N)}`;
    }
    function G(z) {
      return z instanceof t.Name ? z : (0, t._)`(${z})`;
    }
  })(Kc)), Kc;
}
var De = {}, Uh;
function Le() {
  if (Uh) return De;
  Uh = 1, Object.defineProperty(De, "__esModule", { value: !0 }), De.checkStrictMode = De.getErrorPath = De.Type = De.useFunc = De.setEvaluated = De.evaluatedPropsToName = De.mergeEvaluated = De.eachItem = De.unescapeJsonPointer = De.escapeJsonPointer = De.escapeFragment = De.unescapeFragment = De.schemaRefOrVal = De.schemaHasRulesButRef = De.schemaHasRules = De.checkUnknownRules = De.alwaysValidSchema = De.toHash = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Qs();
  function r(E) {
    const A = {};
    for (const R of E)
      A[R] = !0;
    return A;
  }
  De.toHash = r;
  function i(E, A) {
    return typeof A == "boolean" ? A : Object.keys(A).length === 0 ? !0 : (s(E, A), !a(A, E.self.RULES.all));
  }
  De.alwaysValidSchema = i;
  function s(E, A = E.schema) {
    const { opts: R, self: U } = E;
    if (!R.strictSchema || typeof A == "boolean")
      return;
    const Y = U.RULES.keywords;
    for (const Q in A)
      Y[Q] || b(E, `unknown keyword: "${Q}"`);
  }
  De.checkUnknownRules = s;
  function a(E, A) {
    if (typeof E == "boolean")
      return !E;
    for (const R in E)
      if (A[R])
        return !0;
    return !1;
  }
  De.schemaHasRules = a;
  function c(E, A) {
    if (typeof E == "boolean")
      return !E;
    for (const R in E)
      if (R !== "$ref" && A.all[R])
        return !0;
    return !1;
  }
  De.schemaHasRulesButRef = c;
  function l({ topSchemaRef: E, schemaPath: A }, R, U, Y) {
    if (!Y) {
      if (typeof R == "number" || typeof R == "boolean")
        return R;
      if (typeof R == "string")
        return (0, e._)`${R}`;
    }
    return (0, e._)`${E}${A}${(0, e.getProperty)(U)}`;
  }
  De.schemaRefOrVal = l;
  function d(E) {
    return y(decodeURIComponent(E));
  }
  De.unescapeFragment = d;
  function m(E) {
    return encodeURIComponent(h(E));
  }
  De.escapeFragment = m;
  function h(E) {
    return typeof E == "number" ? `${E}` : E.replace(/~/g, "~0").replace(/\//g, "~1");
  }
  De.escapeJsonPointer = h;
  function y(E) {
    return E.replace(/~1/g, "/").replace(/~0/g, "~");
  }
  De.unescapeJsonPointer = y;
  function g(E, A) {
    if (Array.isArray(E))
      for (const R of E)
        A(R);
    else
      A(E);
  }
  De.eachItem = g;
  function v({ mergeNames: E, mergeToName: A, mergeValues: R, resultToName: U }) {
    return (Y, Q, K, re) => {
      const ie = K === void 0 ? Q : K instanceof e.Name ? (Q instanceof e.Name ? E(Y, Q, K) : A(Y, Q, K), K) : Q instanceof e.Name ? (A(Y, K, Q), Q) : R(Q, K);
      return re === e.Name && !(ie instanceof e.Name) ? U(Y, ie) : ie;
    };
  }
  De.mergeEvaluated = {
    props: v({
      mergeNames: (E, A, R) => E.if((0, e._)`${R} !== true && ${A} !== undefined`, () => {
        E.if((0, e._)`${A} === true`, () => E.assign(R, !0), () => E.assign(R, (0, e._)`${R} || {}`).code((0, e._)`Object.assign(${R}, ${A})`));
      }),
      mergeToName: (E, A, R) => E.if((0, e._)`${R} !== true`, () => {
        A === !0 ? E.assign(R, !0) : (E.assign(R, (0, e._)`${R} || {}`), P(E, R, A));
      }),
      mergeValues: (E, A) => E === !0 ? !0 : { ...E, ...A },
      resultToName: C
    }),
    items: v({
      mergeNames: (E, A, R) => E.if((0, e._)`${R} !== true && ${A} !== undefined`, () => E.assign(R, (0, e._)`${A} === true ? true : ${R} > ${A} ? ${R} : ${A}`)),
      mergeToName: (E, A, R) => E.if((0, e._)`${R} !== true`, () => E.assign(R, A === !0 ? !0 : (0, e._)`${R} > ${A} ? ${R} : ${A}`)),
      mergeValues: (E, A) => E === !0 ? !0 : Math.max(E, A),
      resultToName: (E, A) => E.var("items", A)
    })
  };
  function C(E, A) {
    if (A === !0)
      return E.var("props", !0);
    const R = E.var("props", (0, e._)`{}`);
    return A !== void 0 && P(E, R, A), R;
  }
  De.evaluatedPropsToName = C;
  function P(E, A, R) {
    Object.keys(R).forEach((U) => E.assign((0, e._)`${A}${(0, e.getProperty)(U)}`, !0));
  }
  De.setEvaluated = P;
  const S = {};
  function w(E, A) {
    return E.scopeValue("func", {
      ref: A,
      code: S[A.code] || (S[A.code] = new t._Code(A.code))
    });
  }
  De.useFunc = w;
  var f;
  (function(E) {
    E[E.Num = 0] = "Num", E[E.Str = 1] = "Str";
  })(f || (De.Type = f = {}));
  function _(E, A, R) {
    if (E instanceof e.Name) {
      const U = A === f.Num;
      return R ? U ? (0, e._)`"[" + ${E} + "]"` : (0, e._)`"['" + ${E} + "']"` : U ? (0, e._)`"/" + ${E}` : (0, e._)`"/" + ${E}.replace(/~/g, "~0").replace(/\\//g, "~1")`;
    }
    return R ? (0, e.getProperty)(E).toString() : "/" + h(E);
  }
  De.getErrorPath = _;
  function b(E, A, R = E.opts.strictSchema) {
    if (R) {
      if (A = `strict mode: ${A}`, R === !0)
        throw new Error(A);
      E.self.logger.warn(A);
    }
  }
  return De.checkStrictMode = b, De;
}
var is = {}, qh;
function Pn() {
  if (qh) return is;
  qh = 1, Object.defineProperty(is, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = {
    // validation function arguments
    data: new e.Name("data"),
    // data passed to validation function
    // args passed from referencing schema
    valCxt: new e.Name("valCxt"),
    // validation/data context - should not be used directly, it is destructured to the names below
    instancePath: new e.Name("instancePath"),
    parentData: new e.Name("parentData"),
    parentDataProperty: new e.Name("parentDataProperty"),
    rootData: new e.Name("rootData"),
    // root data - same as the data passed to the first/top validation function
    dynamicAnchors: new e.Name("dynamicAnchors"),
    // used to support recursiveRef and dynamicRef
    // function scoped variables
    vErrors: new e.Name("vErrors"),
    // null or array of validation errors
    errors: new e.Name("errors"),
    // counter of validation errors
    this: new e.Name("this"),
    // "globals"
    self: new e.Name("self"),
    scope: new e.Name("scope"),
    // JTD serialize/parse name for JSON string and position
    json: new e.Name("json"),
    jsonPos: new e.Name("jsonPos"),
    jsonLen: new e.Name("jsonLen"),
    jsonPart: new e.Name("jsonPart")
  };
  return is.default = t, is;
}
var zh;
function ma() {
  return zh || (zh = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.extendErrors = e.resetErrorsCount = e.reportExtraError = e.reportError = e.keyword$DataError = e.keywordError = void 0;
    const t = /* @__PURE__ */ xe(), r = /* @__PURE__ */ Le(), i = /* @__PURE__ */ Pn();
    e.keywordError = {
      message: ({ keyword: S }) => (0, t.str)`must pass "${S}" keyword validation`
    }, e.keyword$DataError = {
      message: ({ keyword: S, schemaType: w }) => w ? (0, t.str)`"${S}" keyword must be ${w} ($data)` : (0, t.str)`"${S}" keyword is invalid ($data)`
    };
    function s(S, w = e.keywordError, f, _) {
      const { it: b } = S, { gen: E, compositeRule: A, allErrors: R } = b, U = y(S, w, f);
      _ ?? (A || R) ? d(E, U) : m(b, (0, t._)`[${U}]`);
    }
    e.reportError = s;
    function a(S, w = e.keywordError, f) {
      const { it: _ } = S, { gen: b, compositeRule: E, allErrors: A } = _, R = y(S, w, f);
      d(b, R), E || A || m(_, i.default.vErrors);
    }
    e.reportExtraError = a;
    function c(S, w) {
      S.assign(i.default.errors, w), S.if((0, t._)`${i.default.vErrors} !== null`, () => S.if(w, () => S.assign((0, t._)`${i.default.vErrors}.length`, w), () => S.assign(i.default.vErrors, null)));
    }
    e.resetErrorsCount = c;
    function l({ gen: S, keyword: w, schemaValue: f, data: _, errsCount: b, it: E }) {
      if (b === void 0)
        throw new Error("ajv implementation error");
      const A = S.name("err");
      S.forRange("i", b, i.default.errors, (R) => {
        S.const(A, (0, t._)`${i.default.vErrors}[${R}]`), S.if((0, t._)`${A}.instancePath === undefined`, () => S.assign((0, t._)`${A}.instancePath`, (0, t.strConcat)(i.default.instancePath, E.errorPath))), S.assign((0, t._)`${A}.schemaPath`, (0, t.str)`${E.errSchemaPath}/${w}`), E.opts.verbose && (S.assign((0, t._)`${A}.schema`, f), S.assign((0, t._)`${A}.data`, _));
      });
    }
    e.extendErrors = l;
    function d(S, w) {
      const f = S.const("err", w);
      S.if((0, t._)`${i.default.vErrors} === null`, () => S.assign(i.default.vErrors, (0, t._)`[${f}]`), (0, t._)`${i.default.vErrors}.push(${f})`), S.code((0, t._)`${i.default.errors}++`);
    }
    function m(S, w) {
      const { gen: f, validateName: _, schemaEnv: b } = S;
      b.$async ? f.throw((0, t._)`new ${S.ValidationError}(${w})`) : (f.assign((0, t._)`${_}.errors`, w), f.return(!1));
    }
    const h = {
      keyword: new t.Name("keyword"),
      schemaPath: new t.Name("schemaPath"),
      // also used in JTD errors
      params: new t.Name("params"),
      propertyName: new t.Name("propertyName"),
      message: new t.Name("message"),
      schema: new t.Name("schema"),
      parentSchema: new t.Name("parentSchema")
    };
    function y(S, w, f) {
      const { createErrors: _ } = S.it;
      return _ === !1 ? (0, t._)`{}` : g(S, w, f);
    }
    function g(S, w, f = {}) {
      const { gen: _, it: b } = S, E = [
        v(b, f),
        C(S, f)
      ];
      return P(S, w, E), _.object(...E);
    }
    function v({ errorPath: S }, { instancePath: w }) {
      const f = w ? (0, t.str)`${S}${(0, r.getErrorPath)(w, r.Type.Str)}` : S;
      return [i.default.instancePath, (0, t.strConcat)(i.default.instancePath, f)];
    }
    function C({ keyword: S, it: { errSchemaPath: w } }, { schemaPath: f, parentSchema: _ }) {
      let b = _ ? w : (0, t.str)`${w}/${S}`;
      return f && (b = (0, t.str)`${b}${(0, r.getErrorPath)(f, r.Type.Str)}`), [h.schemaPath, b];
    }
    function P(S, { params: w, message: f }, _) {
      const { keyword: b, data: E, schemaValue: A, it: R } = S, { opts: U, propertyName: Y, topSchemaRef: Q, schemaPath: K } = R;
      _.push([h.keyword, b], [h.params, typeof w == "function" ? w(S) : w || (0, t._)`{}`]), U.messages && _.push([h.message, typeof f == "function" ? f(S) : f]), U.verbose && _.push([h.schema, A], [h.parentSchema, (0, t._)`${Q}${K}`], [i.default.data, E]), Y && _.push([h.propertyName, Y]);
    }
  })(Gc)), Gc;
}
var jh;
function LD() {
  if (jh) return Ln;
  jh = 1, Object.defineProperty(Ln, "__esModule", { value: !0 }), Ln.boolOrEmptySchema = Ln.topBoolOrEmptySchema = void 0;
  const e = /* @__PURE__ */ ma(), t = /* @__PURE__ */ xe(), r = /* @__PURE__ */ Pn(), i = {
    message: "boolean schema is false"
  };
  function s(l) {
    const { gen: d, schema: m, validateName: h } = l;
    m === !1 ? c(l, !1) : typeof m == "object" && m.$async === !0 ? d.return(r.default.data) : (d.assign((0, t._)`${h}.errors`, null), d.return(!0));
  }
  Ln.topBoolOrEmptySchema = s;
  function a(l, d) {
    const { gen: m, schema: h } = l;
    h === !1 ? (m.var(d, !1), c(l)) : m.var(d, !0);
  }
  Ln.boolOrEmptySchema = a;
  function c(l, d) {
    const { gen: m, data: h } = l, y = {
      gen: m,
      keyword: "false schema",
      data: h,
      schema: !1,
      schemaCode: !1,
      schemaValue: !1,
      params: {},
      it: l
    };
    (0, e.reportError)(y, i, void 0, d);
  }
  return Ln;
}
var Nt = {}, Fn = {}, Wh;
function l_() {
  if (Wh) return Fn;
  Wh = 1, Object.defineProperty(Fn, "__esModule", { value: !0 }), Fn.getRules = Fn.isJSONType = void 0;
  const e = ["string", "number", "integer", "boolean", "null", "object", "array"], t = new Set(e);
  function r(s) {
    return typeof s == "string" && t.has(s);
  }
  Fn.isJSONType = r;
  function i() {
    const s = {
      number: { type: "number", rules: [] },
      string: { type: "string", rules: [] },
      array: { type: "array", rules: [] },
      object: { type: "object", rules: [] }
    };
    return {
      types: { ...s, integer: !0, boolean: !0, null: !0 },
      rules: [{ rules: [] }, s.number, s.string, s.array, s.object],
      post: { rules: [] },
      all: {},
      keywords: {}
    };
  }
  return Fn.getRules = i, Fn;
}
var Jr = {}, Bh;
function d_() {
  if (Bh) return Jr;
  Bh = 1, Object.defineProperty(Jr, "__esModule", { value: !0 }), Jr.shouldUseRule = Jr.shouldUseGroup = Jr.schemaHasRulesForType = void 0;
  function e({ schema: i, self: s }, a) {
    const c = s.RULES.types[a];
    return c && c !== !0 && t(i, c);
  }
  Jr.schemaHasRulesForType = e;
  function t(i, s) {
    return s.rules.some((a) => r(i, a));
  }
  Jr.shouldUseGroup = t;
  function r(i, s) {
    var a;
    return i[s.keyword] !== void 0 || ((a = s.definition.implements) === null || a === void 0 ? void 0 : a.some((c) => i[c] !== void 0));
  }
  return Jr.shouldUseRule = r, Jr;
}
var Hh;
function ea() {
  if (Hh) return Nt;
  Hh = 1, Object.defineProperty(Nt, "__esModule", { value: !0 }), Nt.reportTypeError = Nt.checkDataTypes = Nt.checkDataType = Nt.coerceAndCheckDataType = Nt.getJSONTypes = Nt.getSchemaTypes = Nt.DataType = void 0;
  const e = /* @__PURE__ */ l_(), t = /* @__PURE__ */ d_(), r = /* @__PURE__ */ ma(), i = /* @__PURE__ */ xe(), s = /* @__PURE__ */ Le();
  var a;
  (function(f) {
    f[f.Correct = 0] = "Correct", f[f.Wrong = 1] = "Wrong";
  })(a || (Nt.DataType = a = {}));
  function c(f) {
    const _ = l(f.type);
    if (_.includes("null")) {
      if (f.nullable === !1)
        throw new Error("type: null contradicts nullable: false");
    } else {
      if (!_.length && f.nullable !== void 0)
        throw new Error('"nullable" cannot be used without "type"');
      f.nullable === !0 && _.push("null");
    }
    return _;
  }
  Nt.getSchemaTypes = c;
  function l(f) {
    const _ = Array.isArray(f) ? f : f ? [f] : [];
    if (_.every(e.isJSONType))
      return _;
    throw new Error("type must be JSONType or JSONType[]: " + _.join(","));
  }
  Nt.getJSONTypes = l;
  function d(f, _) {
    const { gen: b, data: E, opts: A } = f, R = h(_, A.coerceTypes), U = _.length > 0 && !(R.length === 0 && _.length === 1 && (0, t.schemaHasRulesForType)(f, _[0]));
    if (U) {
      const Y = C(_, E, A.strictNumbers, a.Wrong);
      b.if(Y, () => {
        R.length ? y(f, _, R) : S(f);
      });
    }
    return U;
  }
  Nt.coerceAndCheckDataType = d;
  const m = /* @__PURE__ */ new Set(["string", "number", "integer", "boolean", "null"]);
  function h(f, _) {
    return _ ? f.filter((b) => m.has(b) || _ === "array" && b === "array") : [];
  }
  function y(f, _, b) {
    const { gen: E, data: A, opts: R } = f, U = E.let("dataType", (0, i._)`typeof ${A}`), Y = E.let("coerced", (0, i._)`undefined`);
    R.coerceTypes === "array" && E.if((0, i._)`${U} == 'object' && Array.isArray(${A}) && ${A}.length == 1`, () => E.assign(A, (0, i._)`${A}[0]`).assign(U, (0, i._)`typeof ${A}`).if(C(_, A, R.strictNumbers), () => E.assign(Y, A))), E.if((0, i._)`${Y} !== undefined`);
    for (const K of b)
      (m.has(K) || K === "array" && R.coerceTypes === "array") && Q(K);
    E.else(), S(f), E.endIf(), E.if((0, i._)`${Y} !== undefined`, () => {
      E.assign(A, Y), g(f, Y);
    });
    function Q(K) {
      switch (K) {
        case "string":
          E.elseIf((0, i._)`${U} == "number" || ${U} == "boolean"`).assign(Y, (0, i._)`"" + ${A}`).elseIf((0, i._)`${A} === null`).assign(Y, (0, i._)`""`);
          return;
        case "number":
          E.elseIf((0, i._)`${U} == "boolean" || ${A} === null
              || (${U} == "string" && ${A} && ${A} == +${A})`).assign(Y, (0, i._)`+${A}`);
          return;
        case "integer":
          E.elseIf((0, i._)`${U} === "boolean" || ${A} === null
              || (${U} === "string" && ${A} && ${A} == +${A} && !(${A} % 1))`).assign(Y, (0, i._)`+${A}`);
          return;
        case "boolean":
          E.elseIf((0, i._)`${A} === "false" || ${A} === 0 || ${A} === null`).assign(Y, !1).elseIf((0, i._)`${A} === "true" || ${A} === 1`).assign(Y, !0);
          return;
        case "null":
          E.elseIf((0, i._)`${A} === "" || ${A} === 0 || ${A} === false`), E.assign(Y, null);
          return;
        case "array":
          E.elseIf((0, i._)`${U} === "string" || ${U} === "number"
              || ${U} === "boolean" || ${A} === null`).assign(Y, (0, i._)`[${A}]`);
      }
    }
  }
  function g({ gen: f, parentData: _, parentDataProperty: b }, E) {
    f.if((0, i._)`${_} !== undefined`, () => f.assign((0, i._)`${_}[${b}]`, E));
  }
  function v(f, _, b, E = a.Correct) {
    const A = E === a.Correct ? i.operators.EQ : i.operators.NEQ;
    let R;
    switch (f) {
      case "null":
        return (0, i._)`${_} ${A} null`;
      case "array":
        R = (0, i._)`Array.isArray(${_})`;
        break;
      case "object":
        R = (0, i._)`${_} && typeof ${_} == "object" && !Array.isArray(${_})`;
        break;
      case "integer":
        R = U((0, i._)`!(${_} % 1) && !isNaN(${_})`);
        break;
      case "number":
        R = U();
        break;
      default:
        return (0, i._)`typeof ${_} ${A} ${f}`;
    }
    return E === a.Correct ? R : (0, i.not)(R);
    function U(Y = i.nil) {
      return (0, i.and)((0, i._)`typeof ${_} == "number"`, Y, b ? (0, i._)`isFinite(${_})` : i.nil);
    }
  }
  Nt.checkDataType = v;
  function C(f, _, b, E) {
    if (f.length === 1)
      return v(f[0], _, b, E);
    let A;
    const R = (0, s.toHash)(f);
    if (R.array && R.object) {
      const U = (0, i._)`typeof ${_} != "object"`;
      A = R.null ? U : (0, i._)`!${_} || ${U}`, delete R.null, delete R.array, delete R.object;
    } else
      A = i.nil;
    R.number && delete R.integer;
    for (const U in R)
      A = (0, i.and)(A, v(U, _, b, E));
    return A;
  }
  Nt.checkDataTypes = C;
  const P = {
    message: ({ schema: f }) => `must be ${f}`,
    params: ({ schema: f, schemaValue: _ }) => typeof f == "string" ? (0, i._)`{type: ${f}}` : (0, i._)`{type: ${_}}`
  };
  function S(f) {
    const _ = w(f);
    (0, r.reportError)(_, P);
  }
  Nt.reportTypeError = S;
  function w(f) {
    const { gen: _, data: b, schema: E } = f, A = (0, s.schemaRefOrVal)(f, E, "type");
    return {
      gen: _,
      keyword: "type",
      data: b,
      schema: E.type,
      schemaCode: A,
      schemaValue: A,
      parentSchema: E,
      params: {},
      it: f
    };
  }
  return Nt;
}
var Ui = {}, Vh;
function FD() {
  if (Vh) return Ui;
  Vh = 1, Object.defineProperty(Ui, "__esModule", { value: !0 }), Ui.assignDefaults = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le();
  function r(s, a) {
    const { properties: c, items: l } = s.schema;
    if (a === "object" && c)
      for (const d in c)
        i(s, d, c[d].default);
    else a === "array" && Array.isArray(l) && l.forEach((d, m) => i(s, m, d.default));
  }
  Ui.assignDefaults = r;
  function i(s, a, c) {
    const { gen: l, compositeRule: d, data: m, opts: h } = s;
    if (c === void 0)
      return;
    const y = (0, e._)`${m}${(0, e.getProperty)(a)}`;
    if (d) {
      (0, t.checkStrictMode)(s, `default is ignored for: ${y}`);
      return;
    }
    let g = (0, e._)`${y} === undefined`;
    h.useDefaults === "empty" && (g = (0, e._)`${g} || ${y} === null || ${y} === ""`), l.if(g, (0, e._)`${y} = ${(0, e.stringify)(c)}`);
  }
  return Ui;
}
var xr = {}, Be = {}, Gh;
function $r() {
  if (Gh) return Be;
  Gh = 1, Object.defineProperty(Be, "__esModule", { value: !0 }), Be.validateUnion = Be.validateArray = Be.usePattern = Be.callValidateCode = Be.schemaProperties = Be.allSchemaProperties = Be.noPropertyInData = Be.propertyInData = Be.isOwnProperty = Be.hasPropFunc = Be.reportMissingProp = Be.checkMissingProp = Be.checkReportMissingProp = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), r = /* @__PURE__ */ Pn(), i = /* @__PURE__ */ Le();
  function s(f, _) {
    const { gen: b, data: E, it: A } = f;
    b.if(h(b, E, _, A.opts.ownProperties), () => {
      f.setParams({ missingProperty: (0, e._)`${_}` }, !0), f.error();
    });
  }
  Be.checkReportMissingProp = s;
  function a({ gen: f, data: _, it: { opts: b } }, E, A) {
    return (0, e.or)(...E.map((R) => (0, e.and)(h(f, _, R, b.ownProperties), (0, e._)`${A} = ${R}`)));
  }
  Be.checkMissingProp = a;
  function c(f, _) {
    f.setParams({ missingProperty: _ }, !0), f.error();
  }
  Be.reportMissingProp = c;
  function l(f) {
    return f.scopeValue("func", {
      // eslint-disable-next-line @typescript-eslint/unbound-method
      ref: Object.prototype.hasOwnProperty,
      code: (0, e._)`Object.prototype.hasOwnProperty`
    });
  }
  Be.hasPropFunc = l;
  function d(f, _, b) {
    return (0, e._)`${l(f)}.call(${_}, ${b})`;
  }
  Be.isOwnProperty = d;
  function m(f, _, b, E) {
    const A = (0, e._)`${_}${(0, e.getProperty)(b)} !== undefined`;
    return E ? (0, e._)`${A} && ${d(f, _, b)}` : A;
  }
  Be.propertyInData = m;
  function h(f, _, b, E) {
    const A = (0, e._)`${_}${(0, e.getProperty)(b)} === undefined`;
    return E ? (0, e.or)(A, (0, e.not)(d(f, _, b))) : A;
  }
  Be.noPropertyInData = h;
  function y(f) {
    return f ? Object.keys(f).filter((_) => _ !== "__proto__") : [];
  }
  Be.allSchemaProperties = y;
  function g(f, _) {
    return y(_).filter((b) => !(0, t.alwaysValidSchema)(f, _[b]));
  }
  Be.schemaProperties = g;
  function v({ schemaCode: f, data: _, it: { gen: b, topSchemaRef: E, schemaPath: A, errorPath: R }, it: U }, Y, Q, K) {
    const re = K ? (0, e._)`${f}, ${_}, ${E}${A}` : _, ie = [
      [r.default.instancePath, (0, e.strConcat)(r.default.instancePath, R)],
      [r.default.parentData, U.parentData],
      [r.default.parentDataProperty, U.parentDataProperty],
      [r.default.rootData, r.default.rootData]
    ];
    U.opts.dynamicRef && ie.push([r.default.dynamicAnchors, r.default.dynamicAnchors]);
    const se = (0, e._)`${re}, ${b.object(...ie)}`;
    return Q !== e.nil ? (0, e._)`${Y}.call(${Q}, ${se})` : (0, e._)`${Y}(${se})`;
  }
  Be.callValidateCode = v;
  const C = (0, e._)`new RegExp`;
  function P({ gen: f, it: { opts: _ } }, b) {
    const E = _.unicodeRegExp ? "u" : "", { regExp: A } = _.code, R = A(b, E);
    return f.scopeValue("pattern", {
      key: R.toString(),
      ref: R,
      code: (0, e._)`${A.code === "new RegExp" ? C : (0, i.useFunc)(f, A)}(${b}, ${E})`
    });
  }
  Be.usePattern = P;
  function S(f) {
    const { gen: _, data: b, keyword: E, it: A } = f, R = _.name("valid");
    if (A.allErrors) {
      const Y = _.let("valid", !0);
      return U(() => _.assign(Y, !1)), Y;
    }
    return _.var(R, !0), U(() => _.break()), R;
    function U(Y) {
      const Q = _.const("len", (0, e._)`${b}.length`);
      _.forRange("i", 0, Q, (K) => {
        f.subschema({
          keyword: E,
          dataProp: K,
          dataPropType: t.Type.Num
        }, R), _.if((0, e.not)(R), Y);
      });
    }
  }
  Be.validateArray = S;
  function w(f) {
    const { gen: _, schema: b, keyword: E, it: A } = f;
    if (!Array.isArray(b))
      throw new Error("ajv implementation error");
    if (b.some((Q) => (0, t.alwaysValidSchema)(A, Q)) && !A.opts.unevaluated)
      return;
    const U = _.let("valid", !1), Y = _.name("_valid");
    _.block(() => b.forEach((Q, K) => {
      const re = f.subschema({
        keyword: E,
        schemaProp: K,
        compositeRule: !0
      }, Y);
      _.assign(U, (0, e._)`${U} || ${Y}`), f.mergeValidEvaluated(re, Y) || _.if((0, e.not)(U));
    })), f.result(U, () => f.reset(), () => f.error(!0));
  }
  return Be.validateUnion = w, Be;
}
var Kh;
function UD() {
  if (Kh) return xr;
  Kh = 1, Object.defineProperty(xr, "__esModule", { value: !0 }), xr.validateKeywordUsage = xr.validSchemaType = xr.funcKeywordCode = xr.macroKeywordCode = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Pn(), r = /* @__PURE__ */ $r(), i = /* @__PURE__ */ ma();
  function s(g, v) {
    const { gen: C, keyword: P, schema: S, parentSchema: w, it: f } = g, _ = v.macro.call(f.self, S, w, f), b = m(C, P, _);
    f.opts.validateSchema !== !1 && f.self.validateSchema(_, !0);
    const E = C.name("valid");
    g.subschema({
      schema: _,
      schemaPath: e.nil,
      errSchemaPath: `${f.errSchemaPath}/${P}`,
      topSchemaRef: b,
      compositeRule: !0
    }, E), g.pass(E, () => g.error(!0));
  }
  xr.macroKeywordCode = s;
  function a(g, v) {
    var C;
    const { gen: P, keyword: S, schema: w, parentSchema: f, $data: _, it: b } = g;
    d(b, v);
    const E = !_ && v.compile ? v.compile.call(b.self, w, f, b) : v.validate, A = m(P, S, E), R = P.let("valid");
    g.block$data(R, U), g.ok((C = v.valid) !== null && C !== void 0 ? C : R);
    function U() {
      if (v.errors === !1)
        K(), v.modifying && c(g), re(() => g.error());
      else {
        const ie = v.async ? Y() : Q();
        v.modifying && c(g), re(() => l(g, ie));
      }
    }
    function Y() {
      const ie = P.let("ruleErrs", null);
      return P.try(() => K((0, e._)`await `), (se) => P.assign(R, !1).if((0, e._)`${se} instanceof ${b.ValidationError}`, () => P.assign(ie, (0, e._)`${se}.errors`), () => P.throw(se))), ie;
    }
    function Q() {
      const ie = (0, e._)`${A}.errors`;
      return P.assign(ie, null), K(e.nil), ie;
    }
    function K(ie = v.async ? (0, e._)`await ` : e.nil) {
      const se = b.opts.passContext ? t.default.this : t.default.self, _e = !("compile" in v && !_ || v.schema === !1);
      P.assign(R, (0, e._)`${ie}${(0, r.callValidateCode)(g, A, se, _e)}`, v.modifying);
    }
    function re(ie) {
      var se;
      P.if((0, e.not)((se = v.valid) !== null && se !== void 0 ? se : R), ie);
    }
  }
  xr.funcKeywordCode = a;
  function c(g) {
    const { gen: v, data: C, it: P } = g;
    v.if(P.parentData, () => v.assign(C, (0, e._)`${P.parentData}[${P.parentDataProperty}]`));
  }
  function l(g, v) {
    const { gen: C } = g;
    C.if((0, e._)`Array.isArray(${v})`, () => {
      C.assign(t.default.vErrors, (0, e._)`${t.default.vErrors} === null ? ${v} : ${t.default.vErrors}.concat(${v})`).assign(t.default.errors, (0, e._)`${t.default.vErrors}.length`), (0, i.extendErrors)(g);
    }, () => g.error());
  }
  function d({ schemaEnv: g }, v) {
    if (v.async && !g.$async)
      throw new Error("async keyword in sync schema");
  }
  function m(g, v, C) {
    if (C === void 0)
      throw new Error(`keyword "${v}" failed to compile`);
    return g.scopeValue("keyword", typeof C == "function" ? { ref: C } : { ref: C, code: (0, e.stringify)(C) });
  }
  function h(g, v, C = !1) {
    return !v.length || v.some((P) => P === "array" ? Array.isArray(g) : P === "object" ? g && typeof g == "object" && !Array.isArray(g) : typeof g == P || C && typeof g > "u");
  }
  xr.validSchemaType = h;
  function y({ schema: g, opts: v, self: C, errSchemaPath: P }, S, w) {
    if (Array.isArray(S.keyword) ? !S.keyword.includes(w) : S.keyword !== w)
      throw new Error("ajv implementation error");
    const f = S.dependencies;
    if (f?.some((_) => !Object.prototype.hasOwnProperty.call(g, _)))
      throw new Error(`parent schema must have dependencies of ${w}: ${f.join(",")}`);
    if (S.validateSchema && !S.validateSchema(g[w])) {
      const b = `keyword "${w}" value is invalid at path "${P}": ` + C.errorsText(S.validateSchema.errors);
      if (v.validateSchema === "log")
        C.logger.error(b);
      else
        throw new Error(b);
    }
  }
  return xr.validateKeywordUsage = y, xr;
}
var Xr = {}, Zh;
function qD() {
  if (Zh) return Xr;
  Zh = 1, Object.defineProperty(Xr, "__esModule", { value: !0 }), Xr.extendSubschemaMode = Xr.extendSubschemaData = Xr.getSubschema = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le();
  function r(a, { keyword: c, schemaProp: l, schema: d, schemaPath: m, errSchemaPath: h, topSchemaRef: y }) {
    if (c !== void 0 && d !== void 0)
      throw new Error('both "keyword" and "schema" passed, only one allowed');
    if (c !== void 0) {
      const g = a.schema[c];
      return l === void 0 ? {
        schema: g,
        schemaPath: (0, e._)`${a.schemaPath}${(0, e.getProperty)(c)}`,
        errSchemaPath: `${a.errSchemaPath}/${c}`
      } : {
        schema: g[l],
        schemaPath: (0, e._)`${a.schemaPath}${(0, e.getProperty)(c)}${(0, e.getProperty)(l)}`,
        errSchemaPath: `${a.errSchemaPath}/${c}/${(0, t.escapeFragment)(l)}`
      };
    }
    if (d !== void 0) {
      if (m === void 0 || h === void 0 || y === void 0)
        throw new Error('"schemaPath", "errSchemaPath" and "topSchemaRef" are required with "schema"');
      return {
        schema: d,
        schemaPath: m,
        topSchemaRef: y,
        errSchemaPath: h
      };
    }
    throw new Error('either "keyword" or "schema" must be passed');
  }
  Xr.getSubschema = r;
  function i(a, c, { dataProp: l, dataPropType: d, data: m, dataTypes: h, propertyName: y }) {
    if (m !== void 0 && l !== void 0)
      throw new Error('both "data" and "dataProp" passed, only one allowed');
    const { gen: g } = c;
    if (l !== void 0) {
      const { errorPath: C, dataPathArr: P, opts: S } = c, w = g.let("data", (0, e._)`${c.data}${(0, e.getProperty)(l)}`, !0);
      v(w), a.errorPath = (0, e.str)`${C}${(0, t.getErrorPath)(l, d, S.jsPropertySyntax)}`, a.parentDataProperty = (0, e._)`${l}`, a.dataPathArr = [...P, a.parentDataProperty];
    }
    if (m !== void 0) {
      const C = m instanceof e.Name ? m : g.let("data", m, !0);
      v(C), y !== void 0 && (a.propertyName = y);
    }
    h && (a.dataTypes = h);
    function v(C) {
      a.data = C, a.dataLevel = c.dataLevel + 1, a.dataTypes = [], c.definedProperties = /* @__PURE__ */ new Set(), a.parentData = c.data, a.dataNames = [...c.dataNames, C];
    }
  }
  Xr.extendSubschemaData = i;
  function s(a, { jtdDiscriminator: c, jtdMetadata: l, compositeRule: d, createErrors: m, allErrors: h }) {
    d !== void 0 && (a.compositeRule = d), m !== void 0 && (a.createErrors = m), h !== void 0 && (a.allErrors = h), a.jtdDiscriminator = c, a.jtdMetadata = l;
  }
  return Xr.extendSubschemaMode = s, Xr;
}
var Zt = {}, Jc, Yh;
function f_() {
  return Yh || (Yh = 1, Jc = function e(t, r) {
    if (t === r) return !0;
    if (t && r && typeof t == "object" && typeof r == "object") {
      if (t.constructor !== r.constructor) return !1;
      var i, s, a;
      if (Array.isArray(t)) {
        if (i = t.length, i != r.length) return !1;
        for (s = i; s-- !== 0; )
          if (!e(t[s], r[s])) return !1;
        return !0;
      }
      if (t.constructor === RegExp) return t.source === r.source && t.flags === r.flags;
      if (t.valueOf !== Object.prototype.valueOf) return t.valueOf() === r.valueOf();
      if (t.toString !== Object.prototype.toString) return t.toString() === r.toString();
      if (a = Object.keys(t), i = a.length, i !== Object.keys(r).length) return !1;
      for (s = i; s-- !== 0; )
        if (!Object.prototype.hasOwnProperty.call(r, a[s])) return !1;
      for (s = i; s-- !== 0; ) {
        var c = a[s];
        if (!e(t[c], r[c])) return !1;
      }
      return !0;
    }
    return t !== t && r !== r;
  }), Jc;
}
var Xc = { exports: {} }, Jh;
function zD() {
  if (Jh) return Xc.exports;
  Jh = 1;
  var e = Xc.exports = function(i, s, a) {
    typeof s == "function" && (a = s, s = {}), a = s.cb || a;
    var c = typeof a == "function" ? a : a.pre || function() {
    }, l = a.post || function() {
    };
    t(s, c, l, i, "", i);
  };
  e.keywords = {
    additionalItems: !0,
    items: !0,
    contains: !0,
    additionalProperties: !0,
    propertyNames: !0,
    not: !0,
    if: !0,
    then: !0,
    else: !0
  }, e.arrayKeywords = {
    items: !0,
    allOf: !0,
    anyOf: !0,
    oneOf: !0
  }, e.propsKeywords = {
    $defs: !0,
    definitions: !0,
    properties: !0,
    patternProperties: !0,
    dependencies: !0
  }, e.skipKeywords = {
    default: !0,
    enum: !0,
    const: !0,
    required: !0,
    maximum: !0,
    minimum: !0,
    exclusiveMaximum: !0,
    exclusiveMinimum: !0,
    multipleOf: !0,
    maxLength: !0,
    minLength: !0,
    pattern: !0,
    format: !0,
    maxItems: !0,
    minItems: !0,
    uniqueItems: !0,
    maxProperties: !0,
    minProperties: !0
  };
  function t(i, s, a, c, l, d, m, h, y, g) {
    if (c && typeof c == "object" && !Array.isArray(c)) {
      s(c, l, d, m, h, y, g);
      for (var v in c) {
        var C = c[v];
        if (Array.isArray(C)) {
          if (v in e.arrayKeywords)
            for (var P = 0; P < C.length; P++)
              t(i, s, a, C[P], l + "/" + v + "/" + P, d, l, v, c, P);
        } else if (v in e.propsKeywords) {
          if (C && typeof C == "object")
            for (var S in C)
              t(i, s, a, C[S], l + "/" + v + "/" + r(S), d, l, v, c, S);
        } else (v in e.keywords || i.allKeys && !(v in e.skipKeywords)) && t(i, s, a, C, l + "/" + v, d, l, v, c);
      }
      a(c, l, d, m, h, y, g);
    }
  }
  function r(i) {
    return i.replace(/~/g, "~0").replace(/\//g, "~1");
  }
  return Xc.exports;
}
var Xh;
function ga() {
  if (Xh) return Zt;
  Xh = 1, Object.defineProperty(Zt, "__esModule", { value: !0 }), Zt.getSchemaRefs = Zt.resolveUrl = Zt.normalizeId = Zt._getFullPath = Zt.getFullPath = Zt.inlineRef = void 0;
  const e = /* @__PURE__ */ Le(), t = f_(), r = zD(), i = /* @__PURE__ */ new Set([
    "type",
    "format",
    "pattern",
    "maxLength",
    "minLength",
    "maxProperties",
    "minProperties",
    "maxItems",
    "minItems",
    "maximum",
    "minimum",
    "uniqueItems",
    "multipleOf",
    "required",
    "enum",
    "const"
  ]);
  function s(P, S = !0) {
    return typeof P == "boolean" ? !0 : S === !0 ? !c(P) : S ? l(P) <= S : !1;
  }
  Zt.inlineRef = s;
  const a = /* @__PURE__ */ new Set([
    "$ref",
    "$recursiveRef",
    "$recursiveAnchor",
    "$dynamicRef",
    "$dynamicAnchor"
  ]);
  function c(P) {
    for (const S in P) {
      if (a.has(S))
        return !0;
      const w = P[S];
      if (Array.isArray(w) && w.some(c) || typeof w == "object" && c(w))
        return !0;
    }
    return !1;
  }
  function l(P) {
    let S = 0;
    for (const w in P) {
      if (w === "$ref")
        return 1 / 0;
      if (S++, !i.has(w) && (typeof P[w] == "object" && (0, e.eachItem)(P[w], (f) => S += l(f)), S === 1 / 0))
        return 1 / 0;
    }
    return S;
  }
  function d(P, S = "", w) {
    w !== !1 && (S = y(S));
    const f = P.parse(S);
    return m(P, f);
  }
  Zt.getFullPath = d;
  function m(P, S) {
    return P.serialize(S).split("#")[0] + "#";
  }
  Zt._getFullPath = m;
  const h = /#\/?$/;
  function y(P) {
    return P ? P.replace(h, "") : "";
  }
  Zt.normalizeId = y;
  function g(P, S, w) {
    return w = y(w), P.resolve(S, w);
  }
  Zt.resolveUrl = g;
  const v = /^[a-z_][-a-z0-9._]*$/i;
  function C(P, S) {
    if (typeof P == "boolean")
      return {};
    const { schemaId: w, uriResolver: f } = this.opts, _ = y(P[w] || S), b = { "": _ }, E = d(f, _, !1), A = {}, R = /* @__PURE__ */ new Set();
    return r(P, { allKeys: !0 }, (Q, K, re, ie) => {
      if (ie === void 0)
        return;
      const se = E + K;
      let _e = b[ie];
      typeof Q[w] == "string" && (_e = qe.call(this, Q[w])), Ge.call(this, Q.$anchor), Ge.call(this, Q.$dynamicAnchor), b[K] = _e;
      function qe(Pe) {
        const ct = this.opts.uriResolver.resolve;
        if (Pe = y(_e ? ct(_e, Pe) : Pe), R.has(Pe))
          throw Y(Pe);
        R.add(Pe);
        let te = this.refs[Pe];
        return typeof te == "string" && (te = this.refs[te]), typeof te == "object" ? U(Q, te.schema, Pe) : Pe !== y(se) && (Pe[0] === "#" ? (U(Q, A[Pe], Pe), A[Pe] = Q) : this.refs[Pe] = se), Pe;
      }
      function Ge(Pe) {
        if (typeof Pe == "string") {
          if (!v.test(Pe))
            throw new Error(`invalid anchor "${Pe}"`);
          qe.call(this, `#${Pe}`);
        }
      }
    }), A;
    function U(Q, K, re) {
      if (K !== void 0 && !t(Q, K))
        throw Y(re);
    }
    function Y(Q) {
      return new Error(`reference "${Q}" resolves to more than one schema`);
    }
  }
  return Zt.getSchemaRefs = C, Zt;
}
var Qh;
function _a() {
  if (Qh) return Yr;
  Qh = 1, Object.defineProperty(Yr, "__esModule", { value: !0 }), Yr.getData = Yr.KeywordCxt = Yr.validateFunctionCode = void 0;
  const e = /* @__PURE__ */ LD(), t = /* @__PURE__ */ ea(), r = /* @__PURE__ */ d_(), i = /* @__PURE__ */ ea(), s = /* @__PURE__ */ FD(), a = /* @__PURE__ */ UD(), c = /* @__PURE__ */ qD(), l = /* @__PURE__ */ xe(), d = /* @__PURE__ */ Pn(), m = /* @__PURE__ */ ga(), h = /* @__PURE__ */ Le(), y = /* @__PURE__ */ ma();
  function g(F) {
    if (E(F) && (R(F), b(F))) {
      S(F);
      return;
    }
    v(F, () => (0, e.topBoolOrEmptySchema)(F));
  }
  Yr.validateFunctionCode = g;
  function v({ gen: F, validateName: j, schema: X, schemaEnv: ne, opts: ue }, be) {
    ue.code.es5 ? F.func(j, (0, l._)`${d.default.data}, ${d.default.valCxt}`, ne.$async, () => {
      F.code((0, l._)`"use strict"; ${f(X, ue)}`), P(F, ue), F.code(be);
    }) : F.func(j, (0, l._)`${d.default.data}, ${C(ue)}`, ne.$async, () => F.code(f(X, ue)).code(be));
  }
  function C(F) {
    return (0, l._)`{${d.default.instancePath}="", ${d.default.parentData}, ${d.default.parentDataProperty}, ${d.default.rootData}=${d.default.data}${F.dynamicRef ? (0, l._)`, ${d.default.dynamicAnchors}={}` : l.nil}}={}`;
  }
  function P(F, j) {
    F.if(d.default.valCxt, () => {
      F.var(d.default.instancePath, (0, l._)`${d.default.valCxt}.${d.default.instancePath}`), F.var(d.default.parentData, (0, l._)`${d.default.valCxt}.${d.default.parentData}`), F.var(d.default.parentDataProperty, (0, l._)`${d.default.valCxt}.${d.default.parentDataProperty}`), F.var(d.default.rootData, (0, l._)`${d.default.valCxt}.${d.default.rootData}`), j.dynamicRef && F.var(d.default.dynamicAnchors, (0, l._)`${d.default.valCxt}.${d.default.dynamicAnchors}`);
    }, () => {
      F.var(d.default.instancePath, (0, l._)`""`), F.var(d.default.parentData, (0, l._)`undefined`), F.var(d.default.parentDataProperty, (0, l._)`undefined`), F.var(d.default.rootData, d.default.data), j.dynamicRef && F.var(d.default.dynamicAnchors, (0, l._)`{}`);
    });
  }
  function S(F) {
    const { schema: j, opts: X, gen: ne } = F;
    v(F, () => {
      X.$comment && j.$comment && ie(F), Q(F), ne.let(d.default.vErrors, null), ne.let(d.default.errors, 0), X.unevaluated && w(F), U(F), se(F);
    });
  }
  function w(F) {
    const { gen: j, validateName: X } = F;
    F.evaluated = j.const("evaluated", (0, l._)`${X}.evaluated`), j.if((0, l._)`${F.evaluated}.dynamicProps`, () => j.assign((0, l._)`${F.evaluated}.props`, (0, l._)`undefined`)), j.if((0, l._)`${F.evaluated}.dynamicItems`, () => j.assign((0, l._)`${F.evaluated}.items`, (0, l._)`undefined`));
  }
  function f(F, j) {
    const X = typeof F == "object" && F[j.schemaId];
    return X && (j.code.source || j.code.process) ? (0, l._)`/*# sourceURL=${X} */` : l.nil;
  }
  function _(F, j) {
    if (E(F) && (R(F), b(F))) {
      A(F, j);
      return;
    }
    (0, e.boolOrEmptySchema)(F, j);
  }
  function b({ schema: F, self: j }) {
    if (typeof F == "boolean")
      return !F;
    for (const X in F)
      if (j.RULES.all[X])
        return !0;
    return !1;
  }
  function E(F) {
    return typeof F.schema != "boolean";
  }
  function A(F, j) {
    const { schema: X, gen: ne, opts: ue } = F;
    ue.$comment && X.$comment && ie(F), K(F), re(F);
    const be = ne.const("_errs", d.default.errors);
    U(F, be), ne.var(j, (0, l._)`${be} === ${d.default.errors}`);
  }
  function R(F) {
    (0, h.checkUnknownRules)(F), Y(F);
  }
  function U(F, j) {
    if (F.opts.jtd)
      return qe(F, [], !1, j);
    const X = (0, t.getSchemaTypes)(F.schema), ne = (0, t.coerceAndCheckDataType)(F, X);
    qe(F, X, !ne, j);
  }
  function Y(F) {
    const { schema: j, errSchemaPath: X, opts: ne, self: ue } = F;
    j.$ref && ne.ignoreKeywordsWithRef && (0, h.schemaHasRulesButRef)(j, ue.RULES) && ue.logger.warn(`$ref: keywords ignored in schema at path "${X}"`);
  }
  function Q(F) {
    const { schema: j, opts: X } = F;
    j.default !== void 0 && X.useDefaults && X.strictSchema && (0, h.checkStrictMode)(F, "default is ignored in the schema root");
  }
  function K(F) {
    const j = F.schema[F.opts.schemaId];
    j && (F.baseId = (0, m.resolveUrl)(F.opts.uriResolver, F.baseId, j));
  }
  function re(F) {
    if (F.schema.$async && !F.schemaEnv.$async)
      throw new Error("async schema in sync schema");
  }
  function ie({ gen: F, schemaEnv: j, schema: X, errSchemaPath: ne, opts: ue }) {
    const be = X.$comment;
    if (ue.$comment === !0)
      F.code((0, l._)`${d.default.self}.logger.log(${be})`);
    else if (typeof ue.$comment == "function") {
      const It = (0, l.str)`${ne}/$comment`, vt = F.scopeValue("root", { ref: j.root });
      F.code((0, l._)`${d.default.self}.opts.$comment(${be}, ${It}, ${vt}.schema)`);
    }
  }
  function se(F) {
    const { gen: j, schemaEnv: X, validateName: ne, ValidationError: ue, opts: be } = F;
    X.$async ? j.if((0, l._)`${d.default.errors} === 0`, () => j.return(d.default.data), () => j.throw((0, l._)`new ${ue}(${d.default.vErrors})`)) : (j.assign((0, l._)`${ne}.errors`, d.default.vErrors), be.unevaluated && _e(F), j.return((0, l._)`${d.default.errors} === 0`));
  }
  function _e({ gen: F, evaluated: j, props: X, items: ne }) {
    X instanceof l.Name && F.assign((0, l._)`${j}.props`, X), ne instanceof l.Name && F.assign((0, l._)`${j}.items`, ne);
  }
  function qe(F, j, X, ne) {
    const { gen: ue, schema: be, data: It, allErrors: vt, opts: Rt, self: jt } = F, { RULES: ft } = jt;
    if (be.$ref && (Rt.ignoreKeywordsWithRef || !(0, h.schemaHasRulesButRef)(be, ft))) {
      ue.block(() => de(F, "$ref", ft.all.$ref.definition));
      return;
    }
    Rt.jtd || Pe(F, j), ue.block(() => {
      for (const Tt of ft.rules)
        Pt(Tt);
      Pt(ft.post);
    });
    function Pt(Tt) {
      (0, r.shouldUseGroup)(be, Tt) && (Tt.type ? (ue.if((0, i.checkDataType)(Tt.type, It, Rt.strictNumbers)), Ge(F, Tt), j.length === 1 && j[0] === Tt.type && X && (ue.else(), (0, i.reportTypeError)(F)), ue.endIf()) : Ge(F, Tt), vt || ue.if((0, l._)`${d.default.errors} === ${ne || 0}`));
    }
  }
  function Ge(F, j) {
    const { gen: X, schema: ne, opts: { useDefaults: ue } } = F;
    ue && (0, s.assignDefaults)(F, j.type), X.block(() => {
      for (const be of j.rules)
        (0, r.shouldUseRule)(ne, be) && de(F, be.keyword, be.definition, j.type);
    });
  }
  function Pe(F, j) {
    F.schemaEnv.meta || !F.opts.strictTypes || (ct(F, j), F.opts.allowUnionTypes || te(F, j), q(F, F.dataTypes));
  }
  function ct(F, j) {
    if (j.length) {
      if (!F.dataTypes.length) {
        F.dataTypes = j;
        return;
      }
      j.forEach((X) => {
        z(F.dataTypes, X) || N(F, `type "${X}" not allowed by context "${F.dataTypes.join(",")}"`);
      }), D(F, j);
    }
  }
  function te(F, j) {
    j.length > 1 && !(j.length === 2 && j.includes("null")) && N(F, "use allowUnionTypes to allow union type keyword");
  }
  function q(F, j) {
    const X = F.self.RULES.all;
    for (const ne in X) {
      const ue = X[ne];
      if (typeof ue == "object" && (0, r.shouldUseRule)(F.schema, ue)) {
        const { type: be } = ue.definition;
        be.length && !be.some((It) => G(j, It)) && N(F, `missing type "${be.join(",")}" for keyword "${ne}"`);
      }
    }
  }
  function G(F, j) {
    return F.includes(j) || j === "number" && F.includes("integer");
  }
  function z(F, j) {
    return F.includes(j) || j === "integer" && F.includes("number");
  }
  function D(F, j) {
    const X = [];
    for (const ne of F.dataTypes)
      z(j, ne) ? X.push(ne) : j.includes("integer") && ne === "number" && X.push("integer");
    F.dataTypes = X;
  }
  function N(F, j) {
    const X = F.schemaEnv.baseId + F.errSchemaPath;
    j += ` at "${X}" (strictTypes)`, (0, h.checkStrictMode)(F, j, F.opts.strictTypes);
  }
  class B {
    constructor(j, X, ne) {
      if ((0, a.validateKeywordUsage)(j, X, ne), this.gen = j.gen, this.allErrors = j.allErrors, this.keyword = ne, this.data = j.data, this.schema = j.schema[ne], this.$data = X.$data && j.opts.$data && this.schema && this.schema.$data, this.schemaValue = (0, h.schemaRefOrVal)(j, this.schema, ne, this.$data), this.schemaType = X.schemaType, this.parentSchema = j.schema, this.params = {}, this.it = j, this.def = X, this.$data)
        this.schemaCode = j.gen.const("vSchema", Ae(this.$data, j));
      else if (this.schemaCode = this.schemaValue, !(0, a.validSchemaType)(this.schema, X.schemaType, X.allowUndefined))
        throw new Error(`${ne} value must be ${JSON.stringify(X.schemaType)}`);
      ("code" in X ? X.trackErrors : X.errors !== !1) && (this.errsCount = j.gen.const("_errs", d.default.errors));
    }
    result(j, X, ne) {
      this.failResult((0, l.not)(j), X, ne);
    }
    failResult(j, X, ne) {
      this.gen.if(j), ne ? ne() : this.error(), X ? (this.gen.else(), X(), this.allErrors && this.gen.endIf()) : this.allErrors ? this.gen.endIf() : this.gen.else();
    }
    pass(j, X) {
      this.failResult((0, l.not)(j), void 0, X);
    }
    fail(j) {
      if (j === void 0) {
        this.error(), this.allErrors || this.gen.if(!1);
        return;
      }
      this.gen.if(j), this.error(), this.allErrors ? this.gen.endIf() : this.gen.else();
    }
    fail$data(j) {
      if (!this.$data)
        return this.fail(j);
      const { schemaCode: X } = this;
      this.fail((0, l._)`${X} !== undefined && (${(0, l.or)(this.invalid$data(), j)})`);
    }
    error(j, X, ne) {
      if (X) {
        this.setParams(X), this._error(j, ne), this.setParams({});
        return;
      }
      this._error(j, ne);
    }
    _error(j, X) {
      (j ? y.reportExtraError : y.reportError)(this, this.def.error, X);
    }
    $dataError() {
      (0, y.reportError)(this, this.def.$dataError || y.keyword$DataError);
    }
    reset() {
      if (this.errsCount === void 0)
        throw new Error('add "trackErrors" to keyword definition');
      (0, y.resetErrorsCount)(this.gen, this.errsCount);
    }
    ok(j) {
      this.allErrors || this.gen.if(j);
    }
    setParams(j, X) {
      X ? Object.assign(this.params, j) : this.params = j;
    }
    block$data(j, X, ne = l.nil) {
      this.gen.block(() => {
        this.check$data(j, ne), X();
      });
    }
    check$data(j = l.nil, X = l.nil) {
      if (!this.$data)
        return;
      const { gen: ne, schemaCode: ue, schemaType: be, def: It } = this;
      ne.if((0, l.or)((0, l._)`${ue} === undefined`, X)), j !== l.nil && ne.assign(j, !0), (be.length || It.validateSchema) && (ne.elseIf(this.invalid$data()), this.$dataError(), j !== l.nil && ne.assign(j, !1)), ne.else();
    }
    invalid$data() {
      const { gen: j, schemaCode: X, schemaType: ne, def: ue, it: be } = this;
      return (0, l.or)(It(), vt());
      function It() {
        if (ne.length) {
          if (!(X instanceof l.Name))
            throw new Error("ajv implementation error");
          const Rt = Array.isArray(ne) ? ne : [ne];
          return (0, l._)`${(0, i.checkDataTypes)(Rt, X, be.opts.strictNumbers, i.DataType.Wrong)}`;
        }
        return l.nil;
      }
      function vt() {
        if (ue.validateSchema) {
          const Rt = j.scopeValue("validate$data", { ref: ue.validateSchema });
          return (0, l._)`!${Rt}(${X})`;
        }
        return l.nil;
      }
    }
    subschema(j, X) {
      const ne = (0, c.getSubschema)(this.it, j);
      (0, c.extendSubschemaData)(ne, this.it, j), (0, c.extendSubschemaMode)(ne, j);
      const ue = { ...this.it, ...ne, items: void 0, props: void 0 };
      return _(ue, X), ue;
    }
    mergeEvaluated(j, X) {
      const { it: ne, gen: ue } = this;
      ne.opts.unevaluated && (ne.props !== !0 && j.props !== void 0 && (ne.props = h.mergeEvaluated.props(ue, j.props, ne.props, X)), ne.items !== !0 && j.items !== void 0 && (ne.items = h.mergeEvaluated.items(ue, j.items, ne.items, X)));
    }
    mergeValidEvaluated(j, X) {
      const { it: ne, gen: ue } = this;
      if (ne.opts.unevaluated && (ne.props !== !0 || ne.items !== !0))
        return ue.if(X, () => this.mergeEvaluated(j, l.Name)), !0;
    }
  }
  Yr.KeywordCxt = B;
  function de(F, j, X, ne) {
    const ue = new B(F, X, j);
    "code" in X ? X.code(ue, ne) : ue.$data && X.validate ? (0, a.funcKeywordCode)(ue, X) : "macro" in X ? (0, a.macroKeywordCode)(ue, X) : (X.compile || X.validate) && (0, a.funcKeywordCode)(ue, X);
  }
  const me = /^\/(?:[^~]|~0|~1)*$/, Ne = /^([0-9]+)(#|\/(?:[^~]|~0|~1)*)?$/;
  function Ae(F, { dataLevel: j, dataNames: X, dataPathArr: ne }) {
    let ue, be;
    if (F === "")
      return d.default.rootData;
    if (F[0] === "/") {
      if (!me.test(F))
        throw new Error(`Invalid JSON-pointer: ${F}`);
      ue = F, be = d.default.rootData;
    } else {
      const jt = Ne.exec(F);
      if (!jt)
        throw new Error(`Invalid JSON-pointer: ${F}`);
      const ft = +jt[1];
      if (ue = jt[2], ue === "#") {
        if (ft >= j)
          throw new Error(Rt("property/index", ft));
        return ne[j - ft];
      }
      if (ft > j)
        throw new Error(Rt("data", ft));
      if (be = X[j - ft], !ue)
        return be;
    }
    let It = be;
    const vt = ue.split("/");
    for (const jt of vt)
      jt && (be = (0, l._)`${be}${(0, l.getProperty)((0, h.unescapeJsonPointer)(jt))}`, It = (0, l._)`${It} && ${be}`);
    return It;
    function Rt(jt, ft) {
      return `Cannot access ${jt} ${ft} levels up, current level is ${j}`;
    }
  }
  return Yr.getData = Ae, Yr;
}
var os = {}, ep;
function Sl() {
  if (ep) return os;
  ep = 1, Object.defineProperty(os, "__esModule", { value: !0 });
  class e extends Error {
    constructor(r) {
      super("validation failed"), this.errors = r, this.ajv = this.validation = !0;
    }
  }
  return os.default = e, os;
}
var ss = {}, tp;
function va() {
  if (tp) return ss;
  tp = 1, Object.defineProperty(ss, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ ga();
  class t extends Error {
    constructor(i, s, a, c) {
      super(c || `can't resolve reference ${a} from id ${s}`), this.missingRef = (0, e.resolveUrl)(i, s, a), this.missingSchema = (0, e.normalizeId)((0, e.getFullPath)(i, this.missingRef));
    }
  }
  return ss.default = t, ss;
}
var dr = {}, rp;
function Cl() {
  if (rp) return dr;
  rp = 1, Object.defineProperty(dr, "__esModule", { value: !0 }), dr.resolveSchema = dr.getCompilingSchema = dr.resolveRef = dr.compileSchema = dr.SchemaEnv = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Sl(), r = /* @__PURE__ */ Pn(), i = /* @__PURE__ */ ga(), s = /* @__PURE__ */ Le(), a = /* @__PURE__ */ _a();
  class c {
    constructor(w) {
      var f;
      this.refs = {}, this.dynamicAnchors = {};
      let _;
      typeof w.schema == "object" && (_ = w.schema), this.schema = w.schema, this.schemaId = w.schemaId, this.root = w.root || this, this.baseId = (f = w.baseId) !== null && f !== void 0 ? f : (0, i.normalizeId)(_?.[w.schemaId || "$id"]), this.schemaPath = w.schemaPath, this.localRefs = w.localRefs, this.meta = w.meta, this.$async = _?.$async, this.refs = {};
    }
  }
  dr.SchemaEnv = c;
  function l(S) {
    const w = h.call(this, S);
    if (w)
      return w;
    const f = (0, i.getFullPath)(this.opts.uriResolver, S.root.baseId), { es5: _, lines: b } = this.opts.code, { ownProperties: E } = this.opts, A = new e.CodeGen(this.scope, { es5: _, lines: b, ownProperties: E });
    let R;
    S.$async && (R = A.scopeValue("Error", {
      ref: t.default,
      code: (0, e._)`require("ajv/dist/runtime/validation_error").default`
    }));
    const U = A.scopeName("validate");
    S.validateName = U;
    const Y = {
      gen: A,
      allErrors: this.opts.allErrors,
      data: r.default.data,
      parentData: r.default.parentData,
      parentDataProperty: r.default.parentDataProperty,
      dataNames: [r.default.data],
      dataPathArr: [e.nil],
      // TODO can its length be used as dataLevel if nil is removed?
      dataLevel: 0,
      dataTypes: [],
      definedProperties: /* @__PURE__ */ new Set(),
      topSchemaRef: A.scopeValue("schema", this.opts.code.source === !0 ? { ref: S.schema, code: (0, e.stringify)(S.schema) } : { ref: S.schema }),
      validateName: U,
      ValidationError: R,
      schema: S.schema,
      schemaEnv: S,
      rootId: f,
      baseId: S.baseId || f,
      schemaPath: e.nil,
      errSchemaPath: S.schemaPath || (this.opts.jtd ? "" : "#"),
      errorPath: (0, e._)`""`,
      opts: this.opts,
      self: this
    };
    let Q;
    try {
      this._compilations.add(S), (0, a.validateFunctionCode)(Y), A.optimize(this.opts.code.optimize);
      const K = A.toString();
      Q = `${A.scopeRefs(r.default.scope)}return ${K}`, this.opts.code.process && (Q = this.opts.code.process(Q, S));
      const ie = new Function(`${r.default.self}`, `${r.default.scope}`, Q)(this, this.scope.get());
      if (this.scope.value(U, { ref: ie }), ie.errors = null, ie.schema = S.schema, ie.schemaEnv = S, S.$async && (ie.$async = !0), this.opts.code.source === !0 && (ie.source = { validateName: U, validateCode: K, scopeValues: A._values }), this.opts.unevaluated) {
        const { props: se, items: _e } = Y;
        ie.evaluated = {
          props: se instanceof e.Name ? void 0 : se,
          items: _e instanceof e.Name ? void 0 : _e,
          dynamicProps: se instanceof e.Name,
          dynamicItems: _e instanceof e.Name
        }, ie.source && (ie.source.evaluated = (0, e.stringify)(ie.evaluated));
      }
      return S.validate = ie, S;
    } catch (K) {
      throw delete S.validate, delete S.validateName, Q && this.logger.error("Error compiling schema, function code:", Q), K;
    } finally {
      this._compilations.delete(S);
    }
  }
  dr.compileSchema = l;
  function d(S, w, f) {
    var _;
    f = (0, i.resolveUrl)(this.opts.uriResolver, w, f);
    const b = S.refs[f];
    if (b)
      return b;
    let E = g.call(this, S, f);
    if (E === void 0) {
      const A = (_ = S.localRefs) === null || _ === void 0 ? void 0 : _[f], { schemaId: R } = this.opts;
      A && (E = new c({ schema: A, schemaId: R, root: S, baseId: w }));
    }
    if (E !== void 0)
      return S.refs[f] = m.call(this, E);
  }
  dr.resolveRef = d;
  function m(S) {
    return (0, i.inlineRef)(S.schema, this.opts.inlineRefs) ? S.schema : S.validate ? S : l.call(this, S);
  }
  function h(S) {
    for (const w of this._compilations)
      if (y(w, S))
        return w;
  }
  dr.getCompilingSchema = h;
  function y(S, w) {
    return S.schema === w.schema && S.root === w.root && S.baseId === w.baseId;
  }
  function g(S, w) {
    let f;
    for (; typeof (f = this.refs[w]) == "string"; )
      w = f;
    return f || this.schemas[w] || v.call(this, S, w);
  }
  function v(S, w) {
    const f = this.opts.uriResolver.parse(w), _ = (0, i._getFullPath)(this.opts.uriResolver, f);
    let b = (0, i.getFullPath)(this.opts.uriResolver, S.baseId, void 0);
    if (Object.keys(S.schema).length > 0 && _ === b)
      return P.call(this, f, S);
    const E = (0, i.normalizeId)(_), A = this.refs[E] || this.schemas[E];
    if (typeof A == "string") {
      const R = v.call(this, S, A);
      return typeof R?.schema != "object" ? void 0 : P.call(this, f, R);
    }
    if (typeof A?.schema == "object") {
      if (A.validate || l.call(this, A), E === (0, i.normalizeId)(w)) {
        const { schema: R } = A, { schemaId: U } = this.opts, Y = R[U];
        return Y && (b = (0, i.resolveUrl)(this.opts.uriResolver, b, Y)), new c({ schema: R, schemaId: U, root: S, baseId: b });
      }
      return P.call(this, f, A);
    }
  }
  dr.resolveSchema = v;
  const C = /* @__PURE__ */ new Set([
    "properties",
    "patternProperties",
    "enum",
    "dependencies",
    "definitions"
  ]);
  function P(S, { baseId: w, schema: f, root: _ }) {
    var b;
    if (((b = S.fragment) === null || b === void 0 ? void 0 : b[0]) !== "/")
      return;
    for (const R of S.fragment.slice(1).split("/")) {
      if (typeof f == "boolean")
        return;
      const U = f[(0, s.unescapeFragment)(R)];
      if (U === void 0)
        return;
      f = U;
      const Y = typeof f == "object" && f[this.opts.schemaId];
      !C.has(R) && Y && (w = (0, i.resolveUrl)(this.opts.uriResolver, w, Y));
    }
    let E;
    if (typeof f != "boolean" && f.$ref && !(0, s.schemaHasRulesButRef)(f, this.RULES)) {
      const R = (0, i.resolveUrl)(this.opts.uriResolver, w, f.$ref);
      E = v.call(this, _, R);
    }
    const { schemaId: A } = this.opts;
    if (E = E || new c({ schema: f, schemaId: A, root: _, baseId: w }), E.schema !== E.root.schema)
      return E;
  }
  return dr;
}
const jD = "https://raw.githubusercontent.com/ajv-validator/ajv/master/lib/refs/data.json#", WD = "Meta-schema for $data reference (JSON AnySchema extension proposal)", BD = "object", HD = ["$data"], VD = { $data: { type: "string", anyOf: [{ format: "relative-json-pointer" }, { format: "json-pointer" }] } }, GD = !1, KD = {
  $id: jD,
  description: WD,
  type: BD,
  required: HD,
  properties: VD,
  additionalProperties: GD
};
var as = {}, qi = { exports: {} }, Qc, np;
function h_() {
  if (np) return Qc;
  np = 1;
  const e = RegExp.prototype.test.bind(/^[\da-f]{8}-[\da-f]{4}-[\da-f]{4}-[\da-f]{4}-[\da-f]{12}$/iu), t = RegExp.prototype.test.bind(/^(?:(?:25[0-5]|2[0-4]\d|1\d{2}|[1-9]\d|\d)\.){3}(?:25[0-5]|2[0-4]\d|1\d{2}|[1-9]\d|\d)$/u);
  function r(g) {
    let v = "", C = 0, P = 0;
    for (P = 0; P < g.length; P++)
      if (C = g[P].charCodeAt(0), C !== 48) {
        if (!(C >= 48 && C <= 57 || C >= 65 && C <= 70 || C >= 97 && C <= 102))
          return "";
        v += g[P];
        break;
      }
    for (P += 1; P < g.length; P++) {
      if (C = g[P].charCodeAt(0), !(C >= 48 && C <= 57 || C >= 65 && C <= 70 || C >= 97 && C <= 102))
        return "";
      v += g[P];
    }
    return v;
  }
  const i = RegExp.prototype.test.bind(/[^!"$&'()*+,\-.;=_`a-z{}~]/u);
  function s(g) {
    return g.length = 0, !0;
  }
  function a(g, v, C) {
    if (g.length) {
      const P = r(g);
      if (P !== "")
        v.push(P);
      else
        return C.error = !0, !1;
      g.length = 0;
    }
    return !0;
  }
  function c(g) {
    let v = 0;
    const C = { error: !1, address: "", zone: "" }, P = [], S = [];
    let w = !1, f = !1, _ = a;
    for (let b = 0; b < g.length; b++) {
      const E = g[b];
      if (!(E === "[" || E === "]"))
        if (E === ":") {
          if (w === !0 && (f = !0), !_(S, P, C))
            break;
          if (++v > 7) {
            C.error = !0;
            break;
          }
          b > 0 && g[b - 1] === ":" && (w = !0), P.push(":");
          continue;
        } else if (E === "%") {
          if (!_(S, P, C))
            break;
          _ = s;
        } else {
          S.push(E);
          continue;
        }
    }
    return S.length && (_ === s ? C.zone = S.join("") : f ? P.push(S.join("")) : P.push(r(S))), C.address = P.join(""), C;
  }
  function l(g) {
    if (d(g, ":") < 2)
      return { host: g, isIPV6: !1 };
    const v = c(g);
    if (v.error)
      return { host: g, isIPV6: !1 };
    {
      let C = v.address, P = v.address;
      return v.zone && (C += "%" + v.zone, P += "%25" + v.zone), { host: C, isIPV6: !0, escapedHost: P };
    }
  }
  function d(g, v) {
    let C = 0;
    for (let P = 0; P < g.length; P++)
      g[P] === v && C++;
    return C;
  }
  function m(g) {
    let v = g;
    const C = [];
    let P = -1, S = 0;
    for (; S = v.length; ) {
      if (S === 1) {
        if (v === ".")
          break;
        if (v === "/") {
          C.push("/");
          break;
        } else {
          C.push(v);
          break;
        }
      } else if (S === 2) {
        if (v[0] === ".") {
          if (v[1] === ".")
            break;
          if (v[1] === "/") {
            v = v.slice(2);
            continue;
          }
        } else if (v[0] === "/" && (v[1] === "." || v[1] === "/")) {
          C.push("/");
          break;
        }
      } else if (S === 3 && v === "/..") {
        C.length !== 0 && C.pop(), C.push("/");
        break;
      }
      if (v[0] === ".") {
        if (v[1] === ".") {
          if (v[2] === "/") {
            v = v.slice(3);
            continue;
          }
        } else if (v[1] === "/") {
          v = v.slice(2);
          continue;
        }
      } else if (v[0] === "/" && v[1] === ".") {
        if (v[2] === "/") {
          v = v.slice(2);
          continue;
        } else if (v[2] === "." && v[3] === "/") {
          v = v.slice(3), C.length !== 0 && C.pop();
          continue;
        }
      }
      if ((P = v.indexOf("/", 1)) === -1) {
        C.push(v);
        break;
      } else
        C.push(v.slice(0, P)), v = v.slice(P);
    }
    return C.join("");
  }
  function h(g, v) {
    const C = v !== !0 ? escape : unescape;
    return g.scheme !== void 0 && (g.scheme = C(g.scheme)), g.userinfo !== void 0 && (g.userinfo = C(g.userinfo)), g.host !== void 0 && (g.host = C(g.host)), g.path !== void 0 && (g.path = C(g.path)), g.query !== void 0 && (g.query = C(g.query)), g.fragment !== void 0 && (g.fragment = C(g.fragment)), g;
  }
  function y(g) {
    const v = [];
    if (g.userinfo !== void 0 && (v.push(g.userinfo), v.push("@")), g.host !== void 0) {
      let C = unescape(g.host);
      if (!t(C)) {
        const P = l(C);
        P.isIPV6 === !0 ? C = `[${P.escapedHost}]` : C = g.host;
      }
      v.push(C);
    }
    return (typeof g.port == "number" || typeof g.port == "string") && (v.push(":"), v.push(String(g.port))), v.length ? v.join("") : void 0;
  }
  return Qc = {
    nonSimpleDomain: i,
    recomposeAuthority: y,
    normalizeComponentEncoding: h,
    removeDotSegments: m,
    isIPv4: t,
    isUUID: e,
    normalizeIPv6: l,
    stringArrayToHexStripped: r
  }, Qc;
}
var eu, ip;
function ZD() {
  if (ip) return eu;
  ip = 1;
  const { isUUID: e } = h_(), t = /([\da-z][\d\-a-z]{0,31}):((?:[\w!$'()*+,\-.:;=@]|%[\da-f]{2})+)/iu, r = (
    /** @type {const} */
    [
      "http",
      "https",
      "ws",
      "wss",
      "urn",
      "urn:uuid"
    ]
  );
  function i(E) {
    return r.indexOf(
      /** @type {*} */
      E
    ) !== -1;
  }
  function s(E) {
    return E.secure === !0 ? !0 : E.secure === !1 ? !1 : E.scheme ? E.scheme.length === 3 && (E.scheme[0] === "w" || E.scheme[0] === "W") && (E.scheme[1] === "s" || E.scheme[1] === "S") && (E.scheme[2] === "s" || E.scheme[2] === "S") : !1;
  }
  function a(E) {
    return E.host || (E.error = E.error || "HTTP URIs must have a host."), E;
  }
  function c(E) {
    const A = String(E.scheme).toLowerCase() === "https";
    return (E.port === (A ? 443 : 80) || E.port === "") && (E.port = void 0), E.path || (E.path = "/"), E;
  }
  function l(E) {
    return E.secure = s(E), E.resourceName = (E.path || "/") + (E.query ? "?" + E.query : ""), E.path = void 0, E.query = void 0, E;
  }
  function d(E) {
    if ((E.port === (s(E) ? 443 : 80) || E.port === "") && (E.port = void 0), typeof E.secure == "boolean" && (E.scheme = E.secure ? "wss" : "ws", E.secure = void 0), E.resourceName) {
      const [A, R] = E.resourceName.split("?");
      E.path = A && A !== "/" ? A : void 0, E.query = R, E.resourceName = void 0;
    }
    return E.fragment = void 0, E;
  }
  function m(E, A) {
    if (!E.path)
      return E.error = "URN can not be parsed", E;
    const R = E.path.match(t);
    if (R) {
      const U = A.scheme || E.scheme || "urn";
      E.nid = R[1].toLowerCase(), E.nss = R[2];
      const Y = `${U}:${A.nid || E.nid}`, Q = b(Y);
      E.path = void 0, Q && (E = Q.parse(E, A));
    } else
      E.error = E.error || "URN can not be parsed.";
    return E;
  }
  function h(E, A) {
    if (E.nid === void 0)
      throw new Error("URN without nid cannot be serialized");
    const R = A.scheme || E.scheme || "urn", U = E.nid.toLowerCase(), Y = `${R}:${A.nid || U}`, Q = b(Y);
    Q && (E = Q.serialize(E, A));
    const K = E, re = E.nss;
    return K.path = `${U || A.nid}:${re}`, A.skipEscape = !0, K;
  }
  function y(E, A) {
    const R = E;
    return R.uuid = R.nss, R.nss = void 0, !A.tolerant && (!R.uuid || !e(R.uuid)) && (R.error = R.error || "UUID is not valid."), R;
  }
  function g(E) {
    const A = E;
    return A.nss = (E.uuid || "").toLowerCase(), A;
  }
  const v = (
    /** @type {SchemeHandler} */
    {
      scheme: "http",
      domainHost: !0,
      parse: a,
      serialize: c
    }
  ), C = (
    /** @type {SchemeHandler} */
    {
      scheme: "https",
      domainHost: v.domainHost,
      parse: a,
      serialize: c
    }
  ), P = (
    /** @type {SchemeHandler} */
    {
      scheme: "ws",
      domainHost: !0,
      parse: l,
      serialize: d
    }
  ), S = (
    /** @type {SchemeHandler} */
    {
      scheme: "wss",
      domainHost: P.domainHost,
      parse: P.parse,
      serialize: P.serialize
    }
  ), _ = (
    /** @type {Record<SchemeName, SchemeHandler>} */
    {
      http: v,
      https: C,
      ws: P,
      wss: S,
      urn: (
        /** @type {SchemeHandler} */
        {
          scheme: "urn",
          parse: m,
          serialize: h,
          skipNormalize: !0
        }
      ),
      "urn:uuid": (
        /** @type {SchemeHandler} */
        {
          scheme: "urn:uuid",
          parse: y,
          serialize: g,
          skipNormalize: !0
        }
      )
    }
  );
  Object.setPrototypeOf(_, null);
  function b(E) {
    return E && (_[
      /** @type {SchemeName} */
      E
    ] || _[
      /** @type {SchemeName} */
      E.toLowerCase()
    ]) || void 0;
  }
  return eu = {
    wsIsSecure: s,
    SCHEMES: _,
    isValidSchemeName: i,
    getSchemeHandler: b
  }, eu;
}
var op;
function YD() {
  if (op) return qi.exports;
  op = 1;
  const { normalizeIPv6: e, removeDotSegments: t, recomposeAuthority: r, normalizeComponentEncoding: i, isIPv4: s, nonSimpleDomain: a } = h_(), { SCHEMES: c, getSchemeHandler: l } = ZD();
  function d(S, w) {
    return typeof S == "string" ? S = /** @type {T} */
    g(C(S, w), w) : typeof S == "object" && (S = /** @type {T} */
    C(g(S, w), w)), S;
  }
  function m(S, w, f) {
    const _ = f ? Object.assign({ scheme: "null" }, f) : { scheme: "null" }, b = h(C(S, _), C(w, _), _, !0);
    return _.skipEscape = !0, g(b, _);
  }
  function h(S, w, f, _) {
    const b = {};
    return _ || (S = C(g(S, f), f), w = C(g(w, f), f)), f = f || {}, !f.tolerant && w.scheme ? (b.scheme = w.scheme, b.userinfo = w.userinfo, b.host = w.host, b.port = w.port, b.path = t(w.path || ""), b.query = w.query) : (w.userinfo !== void 0 || w.host !== void 0 || w.port !== void 0 ? (b.userinfo = w.userinfo, b.host = w.host, b.port = w.port, b.path = t(w.path || ""), b.query = w.query) : (w.path ? (w.path[0] === "/" ? b.path = t(w.path) : ((S.userinfo !== void 0 || S.host !== void 0 || S.port !== void 0) && !S.path ? b.path = "/" + w.path : S.path ? b.path = S.path.slice(0, S.path.lastIndexOf("/") + 1) + w.path : b.path = w.path, b.path = t(b.path)), b.query = w.query) : (b.path = S.path, w.query !== void 0 ? b.query = w.query : b.query = S.query), b.userinfo = S.userinfo, b.host = S.host, b.port = S.port), b.scheme = S.scheme), b.fragment = w.fragment, b;
  }
  function y(S, w, f) {
    return typeof S == "string" ? (S = unescape(S), S = g(i(C(S, f), !0), { ...f, skipEscape: !0 })) : typeof S == "object" && (S = g(i(S, !0), { ...f, skipEscape: !0 })), typeof w == "string" ? (w = unescape(w), w = g(i(C(w, f), !0), { ...f, skipEscape: !0 })) : typeof w == "object" && (w = g(i(w, !0), { ...f, skipEscape: !0 })), S.toLowerCase() === w.toLowerCase();
  }
  function g(S, w) {
    const f = {
      host: S.host,
      scheme: S.scheme,
      userinfo: S.userinfo,
      port: S.port,
      path: S.path,
      query: S.query,
      nid: S.nid,
      nss: S.nss,
      uuid: S.uuid,
      fragment: S.fragment,
      reference: S.reference,
      resourceName: S.resourceName,
      secure: S.secure,
      error: ""
    }, _ = Object.assign({}, w), b = [], E = l(_.scheme || f.scheme);
    E && E.serialize && E.serialize(f, _), f.path !== void 0 && (_.skipEscape ? f.path = unescape(f.path) : (f.path = escape(f.path), f.scheme !== void 0 && (f.path = f.path.split("%3A").join(":")))), _.reference !== "suffix" && f.scheme && b.push(f.scheme, ":");
    const A = r(f);
    if (A !== void 0 && (_.reference !== "suffix" && b.push("//"), b.push(A), f.path && f.path[0] !== "/" && b.push("/")), f.path !== void 0) {
      let R = f.path;
      !_.absolutePath && (!E || !E.absolutePath) && (R = t(R)), A === void 0 && R[0] === "/" && R[1] === "/" && (R = "/%2F" + R.slice(2)), b.push(R);
    }
    return f.query !== void 0 && b.push("?", f.query), f.fragment !== void 0 && b.push("#", f.fragment), b.join("");
  }
  const v = /^(?:([^#/:?]+):)?(?:\/\/((?:([^#/?@]*)@)?(\[[^#/?\]]+\]|[^#/:?]*)(?::(\d*))?))?([^#?]*)(?:\?([^#]*))?(?:#((?:.|[\n\r])*))?/u;
  function C(S, w) {
    const f = Object.assign({}, w), _ = {
      scheme: void 0,
      userinfo: void 0,
      host: "",
      port: void 0,
      path: "",
      query: void 0,
      fragment: void 0
    };
    let b = !1;
    f.reference === "suffix" && (f.scheme ? S = f.scheme + ":" + S : S = "//" + S);
    const E = S.match(v);
    if (E) {
      if (_.scheme = E[1], _.userinfo = E[3], _.host = E[4], _.port = parseInt(E[5], 10), _.path = E[6] || "", _.query = E[7], _.fragment = E[8], isNaN(_.port) && (_.port = E[5]), _.host)
        if (s(_.host) === !1) {
          const U = e(_.host);
          _.host = U.host.toLowerCase(), b = U.isIPV6;
        } else
          b = !0;
      _.scheme === void 0 && _.userinfo === void 0 && _.host === void 0 && _.port === void 0 && _.query === void 0 && !_.path ? _.reference = "same-document" : _.scheme === void 0 ? _.reference = "relative" : _.fragment === void 0 ? _.reference = "absolute" : _.reference = "uri", f.reference && f.reference !== "suffix" && f.reference !== _.reference && (_.error = _.error || "URI is not a " + f.reference + " reference.");
      const A = l(f.scheme || _.scheme);
      if (!f.unicodeSupport && (!A || !A.unicodeSupport) && _.host && (f.domainHost || A && A.domainHost) && b === !1 && a(_.host))
        try {
          _.host = URL.domainToASCII(_.host.toLowerCase());
        } catch (R) {
          _.error = _.error || "Host's domain name can not be converted to ASCII: " + R;
        }
      (!A || A && !A.skipNormalize) && (S.indexOf("%") !== -1 && (_.scheme !== void 0 && (_.scheme = unescape(_.scheme)), _.host !== void 0 && (_.host = unescape(_.host))), _.path && (_.path = escape(unescape(_.path))), _.fragment && (_.fragment = encodeURI(decodeURIComponent(_.fragment)))), A && A.parse && A.parse(_, f);
    } else
      _.error = _.error || "URI can not be parsed.";
    return _;
  }
  const P = {
    SCHEMES: c,
    normalize: d,
    resolve: m,
    resolveComponent: h,
    equal: y,
    serialize: g,
    parse: C
  };
  return qi.exports = P, qi.exports.default = P, qi.exports.fastUri = P, qi.exports;
}
var sp;
function JD() {
  if (sp) return as;
  sp = 1, Object.defineProperty(as, "__esModule", { value: !0 });
  const e = YD();
  return e.code = 'require("ajv/dist/runtime/uri").default', as.default = e, as;
}
var ap;
function XD() {
  return ap || (ap = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.CodeGen = e.Name = e.nil = e.stringify = e.str = e._ = e.KeywordCxt = void 0;
    var t = /* @__PURE__ */ _a();
    Object.defineProperty(e, "KeywordCxt", { enumerable: !0, get: function() {
      return t.KeywordCxt;
    } });
    var r = /* @__PURE__ */ xe();
    Object.defineProperty(e, "_", { enumerable: !0, get: function() {
      return r._;
    } }), Object.defineProperty(e, "str", { enumerable: !0, get: function() {
      return r.str;
    } }), Object.defineProperty(e, "stringify", { enumerable: !0, get: function() {
      return r.stringify;
    } }), Object.defineProperty(e, "nil", { enumerable: !0, get: function() {
      return r.nil;
    } }), Object.defineProperty(e, "Name", { enumerable: !0, get: function() {
      return r.Name;
    } }), Object.defineProperty(e, "CodeGen", { enumerable: !0, get: function() {
      return r.CodeGen;
    } });
    const i = /* @__PURE__ */ Sl(), s = /* @__PURE__ */ va(), a = /* @__PURE__ */ l_(), c = /* @__PURE__ */ Cl(), l = /* @__PURE__ */ xe(), d = /* @__PURE__ */ ga(), m = /* @__PURE__ */ ea(), h = /* @__PURE__ */ Le(), y = KD, g = /* @__PURE__ */ JD(), v = (te, q) => new RegExp(te, q);
    v.code = "new RegExp";
    const C = ["removeAdditional", "useDefaults", "coerceTypes"], P = /* @__PURE__ */ new Set([
      "validate",
      "serialize",
      "parse",
      "wrapper",
      "root",
      "schema",
      "keyword",
      "pattern",
      "formats",
      "validate$data",
      "func",
      "obj",
      "Error"
    ]), S = {
      errorDataPath: "",
      format: "`validateFormats: false` can be used instead.",
      nullable: '"nullable" keyword is supported by default.',
      jsonPointers: "Deprecated jsPropertySyntax can be used instead.",
      extendRefs: "Deprecated ignoreKeywordsWithRef can be used instead.",
      missingRefs: "Pass empty schema with $id that should be ignored to ajv.addSchema.",
      processCode: "Use option `code: {process: (code, schemaEnv: object) => string}`",
      sourceCode: "Use option `code: {source: true}`",
      strictDefaults: "It is default now, see option `strict`.",
      strictKeywords: "It is default now, see option `strict`.",
      uniqueItems: '"uniqueItems" keyword is always validated.',
      unknownFormats: "Disable strict mode or pass `true` to `ajv.addFormat` (or `formats` option).",
      cache: "Map is used as cache, schema object as key.",
      serialize: "Map is used as cache, schema object as key.",
      ajvErrors: "It is default now."
    }, w = {
      ignoreKeywordsWithRef: "",
      jsPropertySyntax: "",
      unicode: '"minLength"/"maxLength" account for unicode characters by default.'
    }, f = 200;
    function _(te) {
      var q, G, z, D, N, B, de, me, Ne, Ae, F, j, X, ne, ue, be, It, vt, Rt, jt, ft, Pt, Tt, sn, Ei;
      const Pr = te.strict, Ii = (q = te.code) === null || q === void 0 ? void 0 : q.optimize, an = Ii === !0 || Ii === void 0 ? 1 : Ii || 0, zr = (z = (G = te.code) === null || G === void 0 ? void 0 : G.regExp) !== null && z !== void 0 ? z : v, bi = (D = te.uriResolver) !== null && D !== void 0 ? D : g.default;
      return {
        strictSchema: (B = (N = te.strictSchema) !== null && N !== void 0 ? N : Pr) !== null && B !== void 0 ? B : !0,
        strictNumbers: (me = (de = te.strictNumbers) !== null && de !== void 0 ? de : Pr) !== null && me !== void 0 ? me : !0,
        strictTypes: (Ae = (Ne = te.strictTypes) !== null && Ne !== void 0 ? Ne : Pr) !== null && Ae !== void 0 ? Ae : "log",
        strictTuples: (j = (F = te.strictTuples) !== null && F !== void 0 ? F : Pr) !== null && j !== void 0 ? j : "log",
        strictRequired: (ne = (X = te.strictRequired) !== null && X !== void 0 ? X : Pr) !== null && ne !== void 0 ? ne : !1,
        code: te.code ? { ...te.code, optimize: an, regExp: zr } : { optimize: an, regExp: zr },
        loopRequired: (ue = te.loopRequired) !== null && ue !== void 0 ? ue : f,
        loopEnum: (be = te.loopEnum) !== null && be !== void 0 ? be : f,
        meta: (It = te.meta) !== null && It !== void 0 ? It : !0,
        messages: (vt = te.messages) !== null && vt !== void 0 ? vt : !0,
        inlineRefs: (Rt = te.inlineRefs) !== null && Rt !== void 0 ? Rt : !0,
        schemaId: (jt = te.schemaId) !== null && jt !== void 0 ? jt : "$id",
        addUsedSchema: (ft = te.addUsedSchema) !== null && ft !== void 0 ? ft : !0,
        validateSchema: (Pt = te.validateSchema) !== null && Pt !== void 0 ? Pt : !0,
        validateFormats: (Tt = te.validateFormats) !== null && Tt !== void 0 ? Tt : !0,
        unicodeRegExp: (sn = te.unicodeRegExp) !== null && sn !== void 0 ? sn : !0,
        int32range: (Ei = te.int32range) !== null && Ei !== void 0 ? Ei : !0,
        uriResolver: bi
      };
    }
    class b {
      constructor(q = {}) {
        this.schemas = {}, this.refs = {}, this.formats = {}, this._compilations = /* @__PURE__ */ new Set(), this._loading = {}, this._cache = /* @__PURE__ */ new Map(), q = this.opts = { ...q, ..._(q) };
        const { es5: G, lines: z } = this.opts.code;
        this.scope = new l.ValueScope({ scope: {}, prefixes: P, es5: G, lines: z }), this.logger = re(q.logger);
        const D = q.validateFormats;
        q.validateFormats = !1, this.RULES = (0, a.getRules)(), E.call(this, S, q, "NOT SUPPORTED"), E.call(this, w, q, "DEPRECATED", "warn"), this._metaOpts = Q.call(this), q.formats && U.call(this), this._addVocabularies(), this._addDefaultMetaSchema(), q.keywords && Y.call(this, q.keywords), typeof q.meta == "object" && this.addMetaSchema(q.meta), R.call(this), q.validateFormats = D;
      }
      _addVocabularies() {
        this.addKeyword("$async");
      }
      _addDefaultMetaSchema() {
        const { $data: q, meta: G, schemaId: z } = this.opts;
        let D = y;
        z === "id" && (D = { ...y }, D.id = D.$id, delete D.$id), G && q && this.addMetaSchema(D, D[z], !1);
      }
      defaultMeta() {
        const { meta: q, schemaId: G } = this.opts;
        return this.opts.defaultMeta = typeof q == "object" ? q[G] || q : void 0;
      }
      validate(q, G) {
        let z;
        if (typeof q == "string") {
          if (z = this.getSchema(q), !z)
            throw new Error(`no schema with key or ref "${q}"`);
        } else
          z = this.compile(q);
        const D = z(G);
        return "$async" in z || (this.errors = z.errors), D;
      }
      compile(q, G) {
        const z = this._addSchema(q, G);
        return z.validate || this._compileSchemaEnv(z);
      }
      compileAsync(q, G) {
        if (typeof this.opts.loadSchema != "function")
          throw new Error("options.loadSchema should be a function");
        const { loadSchema: z } = this.opts;
        return D.call(this, q, G);
        async function D(Ae, F) {
          await N.call(this, Ae.$schema);
          const j = this._addSchema(Ae, F);
          return j.validate || B.call(this, j);
        }
        async function N(Ae) {
          Ae && !this.getSchema(Ae) && await D.call(this, { $ref: Ae }, !0);
        }
        async function B(Ae) {
          try {
            return this._compileSchemaEnv(Ae);
          } catch (F) {
            if (!(F instanceof s.default))
              throw F;
            return de.call(this, F), await me.call(this, F.missingSchema), B.call(this, Ae);
          }
        }
        function de({ missingSchema: Ae, missingRef: F }) {
          if (this.refs[Ae])
            throw new Error(`AnySchema ${Ae} is loaded but ${F} cannot be resolved`);
        }
        async function me(Ae) {
          const F = await Ne.call(this, Ae);
          this.refs[Ae] || await N.call(this, F.$schema), this.refs[Ae] || this.addSchema(F, Ae, G);
        }
        async function Ne(Ae) {
          const F = this._loading[Ae];
          if (F)
            return F;
          try {
            return await (this._loading[Ae] = z(Ae));
          } finally {
            delete this._loading[Ae];
          }
        }
      }
      // Adds schema to the instance
      addSchema(q, G, z, D = this.opts.validateSchema) {
        if (Array.isArray(q)) {
          for (const B of q)
            this.addSchema(B, void 0, z, D);
          return this;
        }
        let N;
        if (typeof q == "object") {
          const { schemaId: B } = this.opts;
          if (N = q[B], N !== void 0 && typeof N != "string")
            throw new Error(`schema ${B} must be string`);
        }
        return G = (0, d.normalizeId)(G || N), this._checkUnique(G), this.schemas[G] = this._addSchema(q, z, G, D, !0), this;
      }
      // Add schema that will be used to validate other schemas
      // options in META_IGNORE_OPTIONS are alway set to false
      addMetaSchema(q, G, z = this.opts.validateSchema) {
        return this.addSchema(q, G, !0, z), this;
      }
      //  Validate schema against its meta-schema
      validateSchema(q, G) {
        if (typeof q == "boolean")
          return !0;
        let z;
        if (z = q.$schema, z !== void 0 && typeof z != "string")
          throw new Error("$schema must be a string");
        if (z = z || this.opts.defaultMeta || this.defaultMeta(), !z)
          return this.logger.warn("meta-schema not available"), this.errors = null, !0;
        const D = this.validate(z, q);
        if (!D && G) {
          const N = "schema is invalid: " + this.errorsText();
          if (this.opts.validateSchema === "log")
            this.logger.error(N);
          else
            throw new Error(N);
        }
        return D;
      }
      // Get compiled schema by `key` or `ref`.
      // (`key` that was passed to `addSchema` or full schema reference - `schema.$id` or resolved id)
      getSchema(q) {
        let G;
        for (; typeof (G = A.call(this, q)) == "string"; )
          q = G;
        if (G === void 0) {
          const { schemaId: z } = this.opts, D = new c.SchemaEnv({ schema: {}, schemaId: z });
          if (G = c.resolveSchema.call(this, D, q), !G)
            return;
          this.refs[q] = G;
        }
        return G.validate || this._compileSchemaEnv(G);
      }
      // Remove cached schema(s).
      // If no parameter is passed all schemas but meta-schemas are removed.
      // If RegExp is passed all schemas with key/id matching pattern but meta-schemas are removed.
      // Even if schema is referenced by other schemas it still can be removed as other schemas have local references.
      removeSchema(q) {
        if (q instanceof RegExp)
          return this._removeAllSchemas(this.schemas, q), this._removeAllSchemas(this.refs, q), this;
        switch (typeof q) {
          case "undefined":
            return this._removeAllSchemas(this.schemas), this._removeAllSchemas(this.refs), this._cache.clear(), this;
          case "string": {
            const G = A.call(this, q);
            return typeof G == "object" && this._cache.delete(G.schema), delete this.schemas[q], delete this.refs[q], this;
          }
          case "object": {
            const G = q;
            this._cache.delete(G);
            let z = q[this.opts.schemaId];
            return z && (z = (0, d.normalizeId)(z), delete this.schemas[z], delete this.refs[z]), this;
          }
          default:
            throw new Error("ajv.removeSchema: invalid parameter");
        }
      }
      // add "vocabulary" - a collection of keywords
      addVocabulary(q) {
        for (const G of q)
          this.addKeyword(G);
        return this;
      }
      addKeyword(q, G) {
        let z;
        if (typeof q == "string")
          z = q, typeof G == "object" && (this.logger.warn("these parameters are deprecated, see docs for addKeyword"), G.keyword = z);
        else if (typeof q == "object" && G === void 0) {
          if (G = q, z = G.keyword, Array.isArray(z) && !z.length)
            throw new Error("addKeywords: keyword must be string or non-empty array");
        } else
          throw new Error("invalid addKeywords parameters");
        if (se.call(this, z, G), !G)
          return (0, h.eachItem)(z, (N) => _e.call(this, N)), this;
        Ge.call(this, G);
        const D = {
          ...G,
          type: (0, m.getJSONTypes)(G.type),
          schemaType: (0, m.getJSONTypes)(G.schemaType)
        };
        return (0, h.eachItem)(z, D.type.length === 0 ? (N) => _e.call(this, N, D) : (N) => D.type.forEach((B) => _e.call(this, N, D, B))), this;
      }
      getKeyword(q) {
        const G = this.RULES.all[q];
        return typeof G == "object" ? G.definition : !!G;
      }
      // Remove keyword
      removeKeyword(q) {
        const { RULES: G } = this;
        delete G.keywords[q], delete G.all[q];
        for (const z of G.rules) {
          const D = z.rules.findIndex((N) => N.keyword === q);
          D >= 0 && z.rules.splice(D, 1);
        }
        return this;
      }
      // Add format
      addFormat(q, G) {
        return typeof G == "string" && (G = new RegExp(G)), this.formats[q] = G, this;
      }
      errorsText(q = this.errors, { separator: G = ", ", dataVar: z = "data" } = {}) {
        return !q || q.length === 0 ? "No errors" : q.map((D) => `${z}${D.instancePath} ${D.message}`).reduce((D, N) => D + G + N);
      }
      $dataMetaSchema(q, G) {
        const z = this.RULES.all;
        q = JSON.parse(JSON.stringify(q));
        for (const D of G) {
          const N = D.split("/").slice(1);
          let B = q;
          for (const de of N)
            B = B[de];
          for (const de in z) {
            const me = z[de];
            if (typeof me != "object")
              continue;
            const { $data: Ne } = me.definition, Ae = B[de];
            Ne && Ae && (B[de] = ct(Ae));
          }
        }
        return q;
      }
      _removeAllSchemas(q, G) {
        for (const z in q) {
          const D = q[z];
          (!G || G.test(z)) && (typeof D == "string" ? delete q[z] : D && !D.meta && (this._cache.delete(D.schema), delete q[z]));
        }
      }
      _addSchema(q, G, z, D = this.opts.validateSchema, N = this.opts.addUsedSchema) {
        let B;
        const { schemaId: de } = this.opts;
        if (typeof q == "object")
          B = q[de];
        else {
          if (this.opts.jtd)
            throw new Error("schema must be object");
          if (typeof q != "boolean")
            throw new Error("schema must be object or boolean");
        }
        let me = this._cache.get(q);
        if (me !== void 0)
          return me;
        z = (0, d.normalizeId)(B || z);
        const Ne = d.getSchemaRefs.call(this, q, z);
        return me = new c.SchemaEnv({ schema: q, schemaId: de, meta: G, baseId: z, localRefs: Ne }), this._cache.set(me.schema, me), N && !z.startsWith("#") && (z && this._checkUnique(z), this.refs[z] = me), D && this.validateSchema(q, !0), me;
      }
      _checkUnique(q) {
        if (this.schemas[q] || this.refs[q])
          throw new Error(`schema with key or id "${q}" already exists`);
      }
      _compileSchemaEnv(q) {
        if (q.meta ? this._compileMetaSchema(q) : c.compileSchema.call(this, q), !q.validate)
          throw new Error("ajv implementation error");
        return q.validate;
      }
      _compileMetaSchema(q) {
        const G = this.opts;
        this.opts = this._metaOpts;
        try {
          c.compileSchema.call(this, q);
        } finally {
          this.opts = G;
        }
      }
    }
    b.ValidationError = i.default, b.MissingRefError = s.default, e.default = b;
    function E(te, q, G, z = "error") {
      for (const D in te) {
        const N = D;
        N in q && this.logger[z](`${G}: option ${D}. ${te[N]}`);
      }
    }
    function A(te) {
      return te = (0, d.normalizeId)(te), this.schemas[te] || this.refs[te];
    }
    function R() {
      const te = this.opts.schemas;
      if (te)
        if (Array.isArray(te))
          this.addSchema(te);
        else
          for (const q in te)
            this.addSchema(te[q], q);
    }
    function U() {
      for (const te in this.opts.formats) {
        const q = this.opts.formats[te];
        q && this.addFormat(te, q);
      }
    }
    function Y(te) {
      if (Array.isArray(te)) {
        this.addVocabulary(te);
        return;
      }
      this.logger.warn("keywords option as map is deprecated, pass array");
      for (const q in te) {
        const G = te[q];
        G.keyword || (G.keyword = q), this.addKeyword(G);
      }
    }
    function Q() {
      const te = { ...this.opts };
      for (const q of C)
        delete te[q];
      return te;
    }
    const K = { log() {
    }, warn() {
    }, error() {
    } };
    function re(te) {
      if (te === !1)
        return K;
      if (te === void 0)
        return console;
      if (te.log && te.warn && te.error)
        return te;
      throw new Error("logger must implement log, warn and error methods");
    }
    const ie = /^[a-z_$][a-z0-9_$:-]*$/i;
    function se(te, q) {
      const { RULES: G } = this;
      if ((0, h.eachItem)(te, (z) => {
        if (G.keywords[z])
          throw new Error(`Keyword ${z} is already defined`);
        if (!ie.test(z))
          throw new Error(`Keyword ${z} has invalid name`);
      }), !!q && q.$data && !("code" in q || "validate" in q))
        throw new Error('$data keyword must have "code" or "validate" function');
    }
    function _e(te, q, G) {
      var z;
      const D = q?.post;
      if (G && D)
        throw new Error('keyword with "post" flag cannot have "type"');
      const { RULES: N } = this;
      let B = D ? N.post : N.rules.find(({ type: me }) => me === G);
      if (B || (B = { type: G, rules: [] }, N.rules.push(B)), N.keywords[te] = !0, !q)
        return;
      const de = {
        keyword: te,
        definition: {
          ...q,
          type: (0, m.getJSONTypes)(q.type),
          schemaType: (0, m.getJSONTypes)(q.schemaType)
        }
      };
      q.before ? qe.call(this, B, de, q.before) : B.rules.push(de), N.all[te] = de, (z = q.implements) === null || z === void 0 || z.forEach((me) => this.addKeyword(me));
    }
    function qe(te, q, G) {
      const z = te.rules.findIndex((D) => D.keyword === G);
      z >= 0 ? te.rules.splice(z, 0, q) : (te.rules.push(q), this.logger.warn(`rule ${G} is not defined`));
    }
    function Ge(te) {
      let { metaSchema: q } = te;
      q !== void 0 && (te.$data && this.opts.$data && (q = ct(q)), te.validateSchema = this.compile(q, !0));
    }
    const Pe = {
      $ref: "https://raw.githubusercontent.com/ajv-validator/ajv/master/lib/refs/data.json#"
    };
    function ct(te) {
      return { anyOf: [te, Pe] };
    }
  })(Vc)), Vc;
}
var cs = {}, us = {}, ls = {}, cp;
function QD() {
  if (cp) return ls;
  cp = 1, Object.defineProperty(ls, "__esModule", { value: !0 });
  const e = {
    keyword: "id",
    code() {
      throw new Error('NOT SUPPORTED: keyword "id", use "$id" for schema ID');
    }
  };
  return ls.default = e, ls;
}
var _n = {}, up;
function ex() {
  if (up) return _n;
  up = 1, Object.defineProperty(_n, "__esModule", { value: !0 }), _n.callRef = _n.getValidate = void 0;
  const e = /* @__PURE__ */ va(), t = /* @__PURE__ */ $r(), r = /* @__PURE__ */ xe(), i = /* @__PURE__ */ Pn(), s = /* @__PURE__ */ Cl(), a = /* @__PURE__ */ Le(), c = {
    keyword: "$ref",
    schemaType: "string",
    code(m) {
      const { gen: h, schema: y, it: g } = m, { baseId: v, schemaEnv: C, validateName: P, opts: S, self: w } = g, { root: f } = C;
      if ((y === "#" || y === "#/") && v === f.baseId)
        return b();
      const _ = s.resolveRef.call(w, f, v, y);
      if (_ === void 0)
        throw new e.default(g.opts.uriResolver, v, y);
      if (_ instanceof s.SchemaEnv)
        return E(_);
      return A(_);
      function b() {
        if (C === f)
          return d(m, P, C, C.$async);
        const R = h.scopeValue("root", { ref: f });
        return d(m, (0, r._)`${R}.validate`, f, f.$async);
      }
      function E(R) {
        const U = l(m, R);
        d(m, U, R, R.$async);
      }
      function A(R) {
        const U = h.scopeValue("schema", S.code.source === !0 ? { ref: R, code: (0, r.stringify)(R) } : { ref: R }), Y = h.name("valid"), Q = m.subschema({
          schema: R,
          dataTypes: [],
          schemaPath: r.nil,
          topSchemaRef: U,
          errSchemaPath: y
        }, Y);
        m.mergeEvaluated(Q), m.ok(Y);
      }
    }
  };
  function l(m, h) {
    const { gen: y } = m;
    return h.validate ? y.scopeValue("validate", { ref: h.validate }) : (0, r._)`${y.scopeValue("wrapper", { ref: h })}.validate`;
  }
  _n.getValidate = l;
  function d(m, h, y, g) {
    const { gen: v, it: C } = m, { allErrors: P, schemaEnv: S, opts: w } = C, f = w.passContext ? i.default.this : r.nil;
    g ? _() : b();
    function _() {
      if (!S.$async)
        throw new Error("async schema referenced by sync schema");
      const R = v.let("valid");
      v.try(() => {
        v.code((0, r._)`await ${(0, t.callValidateCode)(m, h, f)}`), A(h), P || v.assign(R, !0);
      }, (U) => {
        v.if((0, r._)`!(${U} instanceof ${C.ValidationError})`, () => v.throw(U)), E(U), P || v.assign(R, !1);
      }), m.ok(R);
    }
    function b() {
      m.result((0, t.callValidateCode)(m, h, f), () => A(h), () => E(h));
    }
    function E(R) {
      const U = (0, r._)`${R}.errors`;
      v.assign(i.default.vErrors, (0, r._)`${i.default.vErrors} === null ? ${U} : ${i.default.vErrors}.concat(${U})`), v.assign(i.default.errors, (0, r._)`${i.default.vErrors}.length`);
    }
    function A(R) {
      var U;
      if (!C.opts.unevaluated)
        return;
      const Y = (U = y?.validate) === null || U === void 0 ? void 0 : U.evaluated;
      if (C.props !== !0)
        if (Y && !Y.dynamicProps)
          Y.props !== void 0 && (C.props = a.mergeEvaluated.props(v, Y.props, C.props));
        else {
          const Q = v.var("props", (0, r._)`${R}.evaluated.props`);
          C.props = a.mergeEvaluated.props(v, Q, C.props, r.Name);
        }
      if (C.items !== !0)
        if (Y && !Y.dynamicItems)
          Y.items !== void 0 && (C.items = a.mergeEvaluated.items(v, Y.items, C.items));
        else {
          const Q = v.var("items", (0, r._)`${R}.evaluated.items`);
          C.items = a.mergeEvaluated.items(v, Q, C.items, r.Name);
        }
    }
  }
  return _n.callRef = d, _n.default = c, _n;
}
var lp;
function tx() {
  if (lp) return us;
  lp = 1, Object.defineProperty(us, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ QD(), t = /* @__PURE__ */ ex(), r = [
    "$schema",
    "$id",
    "$defs",
    "$vocabulary",
    { keyword: "$comment" },
    "definitions",
    e.default,
    t.default
  ];
  return us.default = r, us;
}
var ds = {}, fs = {}, dp;
function rx() {
  if (dp) return fs;
  dp = 1, Object.defineProperty(fs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = e.operators, r = {
    maximum: { okStr: "<=", ok: t.LTE, fail: t.GT },
    minimum: { okStr: ">=", ok: t.GTE, fail: t.LT },
    exclusiveMaximum: { okStr: "<", ok: t.LT, fail: t.GTE },
    exclusiveMinimum: { okStr: ">", ok: t.GT, fail: t.LTE }
  }, i = {
    message: ({ keyword: a, schemaCode: c }) => (0, e.str)`must be ${r[a].okStr} ${c}`,
    params: ({ keyword: a, schemaCode: c }) => (0, e._)`{comparison: ${r[a].okStr}, limit: ${c}}`
  }, s = {
    keyword: Object.keys(r),
    type: "number",
    schemaType: "number",
    $data: !0,
    error: i,
    code(a) {
      const { keyword: c, data: l, schemaCode: d } = a;
      a.fail$data((0, e._)`${l} ${r[c].fail} ${d} || isNaN(${l})`);
    }
  };
  return fs.default = s, fs;
}
var hs = {}, fp;
function nx() {
  if (fp) return hs;
  fp = 1, Object.defineProperty(hs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), r = {
    keyword: "multipleOf",
    type: "number",
    schemaType: "number",
    $data: !0,
    error: {
      message: ({ schemaCode: i }) => (0, e.str)`must be multiple of ${i}`,
      params: ({ schemaCode: i }) => (0, e._)`{multipleOf: ${i}}`
    },
    code(i) {
      const { gen: s, data: a, schemaCode: c, it: l } = i, d = l.opts.multipleOfPrecision, m = s.let("res"), h = d ? (0, e._)`Math.abs(Math.round(${m}) - ${m}) > 1e-${d}` : (0, e._)`${m} !== parseInt(${m})`;
      i.fail$data((0, e._)`(${c} === 0 || (${m} = ${a}/${c}, ${h}))`);
    }
  };
  return hs.default = r, hs;
}
var ps = {}, ms = {}, hp;
function ix() {
  if (hp) return ms;
  hp = 1, Object.defineProperty(ms, "__esModule", { value: !0 });
  function e(t) {
    const r = t.length;
    let i = 0, s = 0, a;
    for (; s < r; )
      i++, a = t.charCodeAt(s++), a >= 55296 && a <= 56319 && s < r && (a = t.charCodeAt(s), (a & 64512) === 56320 && s++);
    return i;
  }
  return ms.default = e, e.code = 'require("ajv/dist/runtime/ucs2length").default', ms;
}
var pp;
function ox() {
  if (pp) return ps;
  pp = 1, Object.defineProperty(ps, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), r = /* @__PURE__ */ ix(), s = {
    keyword: ["maxLength", "minLength"],
    type: "string",
    schemaType: "number",
    $data: !0,
    error: {
      message({ keyword: a, schemaCode: c }) {
        const l = a === "maxLength" ? "more" : "fewer";
        return (0, e.str)`must NOT have ${l} than ${c} characters`;
      },
      params: ({ schemaCode: a }) => (0, e._)`{limit: ${a}}`
    },
    code(a) {
      const { keyword: c, data: l, schemaCode: d, it: m } = a, h = c === "maxLength" ? e.operators.GT : e.operators.LT, y = m.opts.unicode === !1 ? (0, e._)`${l}.length` : (0, e._)`${(0, t.useFunc)(a.gen, r.default)}(${l})`;
      a.fail$data((0, e._)`${y} ${h} ${d}`);
    }
  };
  return ps.default = s, ps;
}
var gs = {}, mp;
function sx() {
  if (mp) return gs;
  mp = 1, Object.defineProperty(gs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ $r(), t = /* @__PURE__ */ Le(), r = /* @__PURE__ */ xe(), s = {
    keyword: "pattern",
    type: "string",
    schemaType: "string",
    $data: !0,
    error: {
      message: ({ schemaCode: a }) => (0, r.str)`must match pattern "${a}"`,
      params: ({ schemaCode: a }) => (0, r._)`{pattern: ${a}}`
    },
    code(a) {
      const { gen: c, data: l, $data: d, schema: m, schemaCode: h, it: y } = a, g = y.opts.unicodeRegExp ? "u" : "";
      if (d) {
        const { regExp: v } = y.opts.code, C = v.code === "new RegExp" ? (0, r._)`new RegExp` : (0, t.useFunc)(c, v), P = c.let("valid");
        c.try(() => c.assign(P, (0, r._)`${C}(${h}, ${g}).test(${l})`), () => c.assign(P, !1)), a.fail$data((0, r._)`!${P}`);
      } else {
        const v = (0, e.usePattern)(a, m);
        a.fail$data((0, r._)`!${v}.test(${l})`);
      }
    }
  };
  return gs.default = s, gs;
}
var _s = {}, gp;
function ax() {
  if (gp) return _s;
  gp = 1, Object.defineProperty(_s, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), r = {
    keyword: ["maxProperties", "minProperties"],
    type: "object",
    schemaType: "number",
    $data: !0,
    error: {
      message({ keyword: i, schemaCode: s }) {
        const a = i === "maxProperties" ? "more" : "fewer";
        return (0, e.str)`must NOT have ${a} than ${s} properties`;
      },
      params: ({ schemaCode: i }) => (0, e._)`{limit: ${i}}`
    },
    code(i) {
      const { keyword: s, data: a, schemaCode: c } = i, l = s === "maxProperties" ? e.operators.GT : e.operators.LT;
      i.fail$data((0, e._)`Object.keys(${a}).length ${l} ${c}`);
    }
  };
  return _s.default = r, _s;
}
var vs = {}, _p;
function cx() {
  if (_p) return vs;
  _p = 1, Object.defineProperty(vs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ $r(), t = /* @__PURE__ */ xe(), r = /* @__PURE__ */ Le(), s = {
    keyword: "required",
    type: "object",
    schemaType: "array",
    $data: !0,
    error: {
      message: ({ params: { missingProperty: a } }) => (0, t.str)`must have required property '${a}'`,
      params: ({ params: { missingProperty: a } }) => (0, t._)`{missingProperty: ${a}}`
    },
    code(a) {
      const { gen: c, schema: l, schemaCode: d, data: m, $data: h, it: y } = a, { opts: g } = y;
      if (!h && l.length === 0)
        return;
      const v = l.length >= g.loopRequired;
      if (y.allErrors ? C() : P(), g.strictRequired) {
        const f = a.parentSchema.properties, { definedProperties: _ } = a.it;
        for (const b of l)
          if (f?.[b] === void 0 && !_.has(b)) {
            const E = y.schemaEnv.baseId + y.errSchemaPath, A = `required property "${b}" is not defined at "${E}" (strictRequired)`;
            (0, r.checkStrictMode)(y, A, y.opts.strictRequired);
          }
      }
      function C() {
        if (v || h)
          a.block$data(t.nil, S);
        else
          for (const f of l)
            (0, e.checkReportMissingProp)(a, f);
      }
      function P() {
        const f = c.let("missing");
        if (v || h) {
          const _ = c.let("valid", !0);
          a.block$data(_, () => w(f, _)), a.ok(_);
        } else
          c.if((0, e.checkMissingProp)(a, l, f)), (0, e.reportMissingProp)(a, f), c.else();
      }
      function S() {
        c.forOf("prop", d, (f) => {
          a.setParams({ missingProperty: f }), c.if((0, e.noPropertyInData)(c, m, f, g.ownProperties), () => a.error());
        });
      }
      function w(f, _) {
        a.setParams({ missingProperty: f }), c.forOf(f, d, () => {
          c.assign(_, (0, e.propertyInData)(c, m, f, g.ownProperties)), c.if((0, t.not)(_), () => {
            a.error(), c.break();
          });
        }, t.nil);
      }
    }
  };
  return vs.default = s, vs;
}
var ys = {}, vp;
function ux() {
  if (vp) return ys;
  vp = 1, Object.defineProperty(ys, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), r = {
    keyword: ["maxItems", "minItems"],
    type: "array",
    schemaType: "number",
    $data: !0,
    error: {
      message({ keyword: i, schemaCode: s }) {
        const a = i === "maxItems" ? "more" : "fewer";
        return (0, e.str)`must NOT have ${a} than ${s} items`;
      },
      params: ({ schemaCode: i }) => (0, e._)`{limit: ${i}}`
    },
    code(i) {
      const { keyword: s, data: a, schemaCode: c } = i, l = s === "maxItems" ? e.operators.GT : e.operators.LT;
      i.fail$data((0, e._)`${a}.length ${l} ${c}`);
    }
  };
  return ys.default = r, ys;
}
var ws = {}, Es = {}, yp;
function Pl() {
  if (yp) return Es;
  yp = 1, Object.defineProperty(Es, "__esModule", { value: !0 });
  const e = f_();
  return e.code = 'require("ajv/dist/runtime/equal").default', Es.default = e, Es;
}
var wp;
function lx() {
  if (wp) return ws;
  wp = 1, Object.defineProperty(ws, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ ea(), t = /* @__PURE__ */ xe(), r = /* @__PURE__ */ Le(), i = /* @__PURE__ */ Pl(), a = {
    keyword: "uniqueItems",
    type: "array",
    schemaType: "boolean",
    $data: !0,
    error: {
      message: ({ params: { i: c, j: l } }) => (0, t.str)`must NOT have duplicate items (items ## ${l} and ${c} are identical)`,
      params: ({ params: { i: c, j: l } }) => (0, t._)`{i: ${c}, j: ${l}}`
    },
    code(c) {
      const { gen: l, data: d, $data: m, schema: h, parentSchema: y, schemaCode: g, it: v } = c;
      if (!m && !h)
        return;
      const C = l.let("valid"), P = y.items ? (0, e.getSchemaTypes)(y.items) : [];
      c.block$data(C, S, (0, t._)`${g} === false`), c.ok(C);
      function S() {
        const b = l.let("i", (0, t._)`${d}.length`), E = l.let("j");
        c.setParams({ i: b, j: E }), l.assign(C, !0), l.if((0, t._)`${b} > 1`, () => (w() ? f : _)(b, E));
      }
      function w() {
        return P.length > 0 && !P.some((b) => b === "object" || b === "array");
      }
      function f(b, E) {
        const A = l.name("item"), R = (0, e.checkDataTypes)(P, A, v.opts.strictNumbers, e.DataType.Wrong), U = l.const("indices", (0, t._)`{}`);
        l.for((0, t._)`;${b}--;`, () => {
          l.let(A, (0, t._)`${d}[${b}]`), l.if(R, (0, t._)`continue`), P.length > 1 && l.if((0, t._)`typeof ${A} == "string"`, (0, t._)`${A} += "_"`), l.if((0, t._)`typeof ${U}[${A}] == "number"`, () => {
            l.assign(E, (0, t._)`${U}[${A}]`), c.error(), l.assign(C, !1).break();
          }).code((0, t._)`${U}[${A}] = ${b}`);
        });
      }
      function _(b, E) {
        const A = (0, r.useFunc)(l, i.default), R = l.name("outer");
        l.label(R).for((0, t._)`;${b}--;`, () => l.for((0, t._)`${E} = ${b}; ${E}--;`, () => l.if((0, t._)`${A}(${d}[${b}], ${d}[${E}])`, () => {
          c.error(), l.assign(C, !1).break(R);
        })));
      }
    }
  };
  return ws.default = a, ws;
}
var Is = {}, Ep;
function dx() {
  if (Ep) return Is;
  Ep = 1, Object.defineProperty(Is, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), r = /* @__PURE__ */ Pl(), s = {
    keyword: "const",
    $data: !0,
    error: {
      message: "must be equal to constant",
      params: ({ schemaCode: a }) => (0, e._)`{allowedValue: ${a}}`
    },
    code(a) {
      const { gen: c, data: l, $data: d, schemaCode: m, schema: h } = a;
      d || h && typeof h == "object" ? a.fail$data((0, e._)`!${(0, t.useFunc)(c, r.default)}(${l}, ${m})`) : a.fail((0, e._)`${h} !== ${l}`);
    }
  };
  return Is.default = s, Is;
}
var bs = {}, Ip;
function fx() {
  if (Ip) return bs;
  Ip = 1, Object.defineProperty(bs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), r = /* @__PURE__ */ Pl(), s = {
    keyword: "enum",
    schemaType: "array",
    $data: !0,
    error: {
      message: "must be equal to one of the allowed values",
      params: ({ schemaCode: a }) => (0, e._)`{allowedValues: ${a}}`
    },
    code(a) {
      const { gen: c, data: l, $data: d, schema: m, schemaCode: h, it: y } = a;
      if (!d && m.length === 0)
        throw new Error("enum must have non-empty array");
      const g = m.length >= y.opts.loopEnum;
      let v;
      const C = () => v ?? (v = (0, t.useFunc)(c, r.default));
      let P;
      if (g || d)
        P = c.let("valid"), a.block$data(P, S);
      else {
        if (!Array.isArray(m))
          throw new Error("ajv implementation error");
        const f = c.const("vSchema", h);
        P = (0, e.or)(...m.map((_, b) => w(f, b)));
      }
      a.pass(P);
      function S() {
        c.assign(P, !1), c.forOf("v", h, (f) => c.if((0, e._)`${C()}(${l}, ${f})`, () => c.assign(P, !0).break()));
      }
      function w(f, _) {
        const b = m[_];
        return typeof b == "object" && b !== null ? (0, e._)`${C()}(${l}, ${f}[${_}])` : (0, e._)`${l} === ${b}`;
      }
    }
  };
  return bs.default = s, bs;
}
var bp;
function hx() {
  if (bp) return ds;
  bp = 1, Object.defineProperty(ds, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ rx(), t = /* @__PURE__ */ nx(), r = /* @__PURE__ */ ox(), i = /* @__PURE__ */ sx(), s = /* @__PURE__ */ ax(), a = /* @__PURE__ */ cx(), c = /* @__PURE__ */ ux(), l = /* @__PURE__ */ lx(), d = /* @__PURE__ */ dx(), m = /* @__PURE__ */ fx(), h = [
    // number
    e.default,
    t.default,
    // string
    r.default,
    i.default,
    // object
    s.default,
    a.default,
    // array
    c.default,
    l.default,
    // any
    { keyword: "type", schemaType: ["string", "array"] },
    { keyword: "nullable", schemaType: "boolean" },
    d.default,
    m.default
  ];
  return ds.default = h, ds;
}
var Ss = {}, si = {}, Sp;
function p_() {
  if (Sp) return si;
  Sp = 1, Object.defineProperty(si, "__esModule", { value: !0 }), si.validateAdditionalItems = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), i = {
    keyword: "additionalItems",
    type: "array",
    schemaType: ["boolean", "object"],
    before: "uniqueItems",
    error: {
      message: ({ params: { len: a } }) => (0, e.str)`must NOT have more than ${a} items`,
      params: ({ params: { len: a } }) => (0, e._)`{limit: ${a}}`
    },
    code(a) {
      const { parentSchema: c, it: l } = a, { items: d } = c;
      if (!Array.isArray(d)) {
        (0, t.checkStrictMode)(l, '"additionalItems" is ignored when "items" is not an array of schemas');
        return;
      }
      s(a, d);
    }
  };
  function s(a, c) {
    const { gen: l, schema: d, data: m, keyword: h, it: y } = a;
    y.items = !0;
    const g = l.const("len", (0, e._)`${m}.length`);
    if (d === !1)
      a.setParams({ len: c.length }), a.pass((0, e._)`${g} <= ${c.length}`);
    else if (typeof d == "object" && !(0, t.alwaysValidSchema)(y, d)) {
      const C = l.var("valid", (0, e._)`${g} <= ${c.length}`);
      l.if((0, e.not)(C), () => v(C)), a.ok(C);
    }
    function v(C) {
      l.forRange("i", c.length, g, (P) => {
        a.subschema({ keyword: h, dataProp: P, dataPropType: t.Type.Num }, C), y.allErrors || l.if((0, e.not)(C), () => l.break());
      });
    }
  }
  return si.validateAdditionalItems = s, si.default = i, si;
}
var Cs = {}, ai = {}, Cp;
function m_() {
  if (Cp) return ai;
  Cp = 1, Object.defineProperty(ai, "__esModule", { value: !0 }), ai.validateTuple = void 0;
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), r = /* @__PURE__ */ $r(), i = {
    keyword: "items",
    type: "array",
    schemaType: ["object", "array", "boolean"],
    before: "uniqueItems",
    code(a) {
      const { schema: c, it: l } = a;
      if (Array.isArray(c))
        return s(a, "additionalItems", c);
      l.items = !0, !(0, t.alwaysValidSchema)(l, c) && a.ok((0, r.validateArray)(a));
    }
  };
  function s(a, c, l = a.schema) {
    const { gen: d, parentSchema: m, data: h, keyword: y, it: g } = a;
    P(m), g.opts.unevaluated && l.length && g.items !== !0 && (g.items = t.mergeEvaluated.items(d, l.length, g.items));
    const v = d.name("valid"), C = d.const("len", (0, e._)`${h}.length`);
    l.forEach((S, w) => {
      (0, t.alwaysValidSchema)(g, S) || (d.if((0, e._)`${C} > ${w}`, () => a.subschema({
        keyword: y,
        schemaProp: w,
        dataProp: w
      }, v)), a.ok(v));
    });
    function P(S) {
      const { opts: w, errSchemaPath: f } = g, _ = l.length, b = _ === S.minItems && (_ === S.maxItems || S[c] === !1);
      if (w.strictTuples && !b) {
        const E = `"${y}" is ${_}-tuple, but minItems or maxItems/${c} are not specified or different at path "${f}"`;
        (0, t.checkStrictMode)(g, E, w.strictTuples);
      }
    }
  }
  return ai.validateTuple = s, ai.default = i, ai;
}
var Pp;
function px() {
  if (Pp) return Cs;
  Pp = 1, Object.defineProperty(Cs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ m_(), t = {
    keyword: "prefixItems",
    type: "array",
    schemaType: ["array"],
    before: "uniqueItems",
    code: (r) => (0, e.validateTuple)(r, "items")
  };
  return Cs.default = t, Cs;
}
var Ps = {}, Tp;
function mx() {
  if (Tp) return Ps;
  Tp = 1, Object.defineProperty(Ps, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), r = /* @__PURE__ */ $r(), i = /* @__PURE__ */ p_(), a = {
    keyword: "items",
    type: "array",
    schemaType: ["object", "boolean"],
    before: "uniqueItems",
    error: {
      message: ({ params: { len: c } }) => (0, e.str)`must NOT have more than ${c} items`,
      params: ({ params: { len: c } }) => (0, e._)`{limit: ${c}}`
    },
    code(c) {
      const { schema: l, parentSchema: d, it: m } = c, { prefixItems: h } = d;
      m.items = !0, !(0, t.alwaysValidSchema)(m, l) && (h ? (0, i.validateAdditionalItems)(c, h) : c.ok((0, r.validateArray)(c)));
    }
  };
  return Ps.default = a, Ps;
}
var Ts = {}, Ap;
function gx() {
  if (Ap) return Ts;
  Ap = 1, Object.defineProperty(Ts, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), i = {
    keyword: "contains",
    type: "array",
    schemaType: ["object", "boolean"],
    before: "uniqueItems",
    trackErrors: !0,
    error: {
      message: ({ params: { min: s, max: a } }) => a === void 0 ? (0, e.str)`must contain at least ${s} valid item(s)` : (0, e.str)`must contain at least ${s} and no more than ${a} valid item(s)`,
      params: ({ params: { min: s, max: a } }) => a === void 0 ? (0, e._)`{minContains: ${s}}` : (0, e._)`{minContains: ${s}, maxContains: ${a}}`
    },
    code(s) {
      const { gen: a, schema: c, parentSchema: l, data: d, it: m } = s;
      let h, y;
      const { minContains: g, maxContains: v } = l;
      m.opts.next ? (h = g === void 0 ? 1 : g, y = v) : h = 1;
      const C = a.const("len", (0, e._)`${d}.length`);
      if (s.setParams({ min: h, max: y }), y === void 0 && h === 0) {
        (0, t.checkStrictMode)(m, '"minContains" == 0 without "maxContains": "contains" keyword ignored');
        return;
      }
      if (y !== void 0 && h > y) {
        (0, t.checkStrictMode)(m, '"minContains" > "maxContains" is always invalid'), s.fail();
        return;
      }
      if ((0, t.alwaysValidSchema)(m, c)) {
        let _ = (0, e._)`${C} >= ${h}`;
        y !== void 0 && (_ = (0, e._)`${_} && ${C} <= ${y}`), s.pass(_);
        return;
      }
      m.items = !0;
      const P = a.name("valid");
      y === void 0 && h === 1 ? w(P, () => a.if(P, () => a.break())) : h === 0 ? (a.let(P, !0), y !== void 0 && a.if((0, e._)`${d}.length > 0`, S)) : (a.let(P, !1), S()), s.result(P, () => s.reset());
      function S() {
        const _ = a.name("_valid"), b = a.let("count", 0);
        w(_, () => a.if(_, () => f(b)));
      }
      function w(_, b) {
        a.forRange("i", 0, C, (E) => {
          s.subschema({
            keyword: "contains",
            dataProp: E,
            dataPropType: t.Type.Num,
            compositeRule: !0
          }, _), b();
        });
      }
      function f(_) {
        a.code((0, e._)`${_}++`), y === void 0 ? a.if((0, e._)`${_} >= ${h}`, () => a.assign(P, !0).break()) : (a.if((0, e._)`${_} > ${y}`, () => a.assign(P, !1).break()), h === 1 ? a.assign(P, !0) : a.if((0, e._)`${_} >= ${h}`, () => a.assign(P, !0)));
      }
    }
  };
  return Ts.default = i, Ts;
}
var tu = {}, Op;
function _x() {
  return Op || (Op = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.validateSchemaDeps = e.validatePropertyDeps = e.error = void 0;
    const t = /* @__PURE__ */ xe(), r = /* @__PURE__ */ Le(), i = /* @__PURE__ */ $r();
    e.error = {
      message: ({ params: { property: d, depsCount: m, deps: h } }) => {
        const y = m === 1 ? "property" : "properties";
        return (0, t.str)`must have ${y} ${h} when property ${d} is present`;
      },
      params: ({ params: { property: d, depsCount: m, deps: h, missingProperty: y } }) => (0, t._)`{property: ${d},
    missingProperty: ${y},
    depsCount: ${m},
    deps: ${h}}`
      // TODO change to reference
    };
    const s = {
      keyword: "dependencies",
      type: "object",
      schemaType: "object",
      error: e.error,
      code(d) {
        const [m, h] = a(d);
        c(d, m), l(d, h);
      }
    };
    function a({ schema: d }) {
      const m = {}, h = {};
      for (const y in d) {
        if (y === "__proto__")
          continue;
        const g = Array.isArray(d[y]) ? m : h;
        g[y] = d[y];
      }
      return [m, h];
    }
    function c(d, m = d.schema) {
      const { gen: h, data: y, it: g } = d;
      if (Object.keys(m).length === 0)
        return;
      const v = h.let("missing");
      for (const C in m) {
        const P = m[C];
        if (P.length === 0)
          continue;
        const S = (0, i.propertyInData)(h, y, C, g.opts.ownProperties);
        d.setParams({
          property: C,
          depsCount: P.length,
          deps: P.join(", ")
        }), g.allErrors ? h.if(S, () => {
          for (const w of P)
            (0, i.checkReportMissingProp)(d, w);
        }) : (h.if((0, t._)`${S} && (${(0, i.checkMissingProp)(d, P, v)})`), (0, i.reportMissingProp)(d, v), h.else());
      }
    }
    e.validatePropertyDeps = c;
    function l(d, m = d.schema) {
      const { gen: h, data: y, keyword: g, it: v } = d, C = h.name("valid");
      for (const P in m)
        (0, r.alwaysValidSchema)(v, m[P]) || (h.if(
          (0, i.propertyInData)(h, y, P, v.opts.ownProperties),
          () => {
            const S = d.subschema({ keyword: g, schemaProp: P }, C);
            d.mergeValidEvaluated(S, C);
          },
          () => h.var(C, !0)
          // TODO var
        ), d.ok(C));
    }
    e.validateSchemaDeps = l, e.default = s;
  })(tu)), tu;
}
var As = {}, Rp;
function vx() {
  if (Rp) return As;
  Rp = 1, Object.defineProperty(As, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), i = {
    keyword: "propertyNames",
    type: "object",
    schemaType: ["object", "boolean"],
    error: {
      message: "property name must be valid",
      params: ({ params: s }) => (0, e._)`{propertyName: ${s.propertyName}}`
    },
    code(s) {
      const { gen: a, schema: c, data: l, it: d } = s;
      if ((0, t.alwaysValidSchema)(d, c))
        return;
      const m = a.name("valid");
      a.forIn("key", l, (h) => {
        s.setParams({ propertyName: h }), s.subschema({
          keyword: "propertyNames",
          data: h,
          dataTypes: ["string"],
          propertyName: h,
          compositeRule: !0
        }, m), a.if((0, e.not)(m), () => {
          s.error(!0), d.allErrors || a.break();
        });
      }), s.ok(m);
    }
  };
  return As.default = i, As;
}
var Os = {}, Dp;
function g_() {
  if (Dp) return Os;
  Dp = 1, Object.defineProperty(Os, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ $r(), t = /* @__PURE__ */ xe(), r = /* @__PURE__ */ Pn(), i = /* @__PURE__ */ Le(), a = {
    keyword: "additionalProperties",
    type: ["object"],
    schemaType: ["boolean", "object"],
    allowUndefined: !0,
    trackErrors: !0,
    error: {
      message: "must NOT have additional properties",
      params: ({ params: c }) => (0, t._)`{additionalProperty: ${c.additionalProperty}}`
    },
    code(c) {
      const { gen: l, schema: d, parentSchema: m, data: h, errsCount: y, it: g } = c;
      if (!y)
        throw new Error("ajv implementation error");
      const { allErrors: v, opts: C } = g;
      if (g.props = !0, C.removeAdditional !== "all" && (0, i.alwaysValidSchema)(g, d))
        return;
      const P = (0, e.allSchemaProperties)(m.properties), S = (0, e.allSchemaProperties)(m.patternProperties);
      w(), c.ok((0, t._)`${y} === ${r.default.errors}`);
      function w() {
        l.forIn("key", h, (A) => {
          !P.length && !S.length ? b(A) : l.if(f(A), () => b(A));
        });
      }
      function f(A) {
        let R;
        if (P.length > 8) {
          const U = (0, i.schemaRefOrVal)(g, m.properties, "properties");
          R = (0, e.isOwnProperty)(l, U, A);
        } else P.length ? R = (0, t.or)(...P.map((U) => (0, t._)`${A} === ${U}`)) : R = t.nil;
        return S.length && (R = (0, t.or)(R, ...S.map((U) => (0, t._)`${(0, e.usePattern)(c, U)}.test(${A})`))), (0, t.not)(R);
      }
      function _(A) {
        l.code((0, t._)`delete ${h}[${A}]`);
      }
      function b(A) {
        if (C.removeAdditional === "all" || C.removeAdditional && d === !1) {
          _(A);
          return;
        }
        if (d === !1) {
          c.setParams({ additionalProperty: A }), c.error(), v || l.break();
          return;
        }
        if (typeof d == "object" && !(0, i.alwaysValidSchema)(g, d)) {
          const R = l.name("valid");
          C.removeAdditional === "failing" ? (E(A, R, !1), l.if((0, t.not)(R), () => {
            c.reset(), _(A);
          })) : (E(A, R), v || l.if((0, t.not)(R), () => l.break()));
        }
      }
      function E(A, R, U) {
        const Y = {
          keyword: "additionalProperties",
          dataProp: A,
          dataPropType: i.Type.Str
        };
        U === !1 && Object.assign(Y, {
          compositeRule: !0,
          createErrors: !1,
          allErrors: !1
        }), c.subschema(Y, R);
      }
    }
  };
  return Os.default = a, Os;
}
var Rs = {}, xp;
function yx() {
  if (xp) return Rs;
  xp = 1, Object.defineProperty(Rs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ _a(), t = /* @__PURE__ */ $r(), r = /* @__PURE__ */ Le(), i = /* @__PURE__ */ g_(), s = {
    keyword: "properties",
    type: "object",
    schemaType: "object",
    code(a) {
      const { gen: c, schema: l, parentSchema: d, data: m, it: h } = a;
      h.opts.removeAdditional === "all" && d.additionalProperties === void 0 && i.default.code(new e.KeywordCxt(h, i.default, "additionalProperties"));
      const y = (0, t.allSchemaProperties)(l);
      for (const S of y)
        h.definedProperties.add(S);
      h.opts.unevaluated && y.length && h.props !== !0 && (h.props = r.mergeEvaluated.props(c, (0, r.toHash)(y), h.props));
      const g = y.filter((S) => !(0, r.alwaysValidSchema)(h, l[S]));
      if (g.length === 0)
        return;
      const v = c.name("valid");
      for (const S of g)
        C(S) ? P(S) : (c.if((0, t.propertyInData)(c, m, S, h.opts.ownProperties)), P(S), h.allErrors || c.else().var(v, !0), c.endIf()), a.it.definedProperties.add(S), a.ok(v);
      function C(S) {
        return h.opts.useDefaults && !h.compositeRule && l[S].default !== void 0;
      }
      function P(S) {
        a.subschema({
          keyword: "properties",
          schemaProp: S,
          dataProp: S
        }, v);
      }
    }
  };
  return Rs.default = s, Rs;
}
var Ds = {}, Np;
function wx() {
  if (Np) return Ds;
  Np = 1, Object.defineProperty(Ds, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ $r(), t = /* @__PURE__ */ xe(), r = /* @__PURE__ */ Le(), i = /* @__PURE__ */ Le(), s = {
    keyword: "patternProperties",
    type: "object",
    schemaType: "object",
    code(a) {
      const { gen: c, schema: l, data: d, parentSchema: m, it: h } = a, { opts: y } = h, g = (0, e.allSchemaProperties)(l), v = g.filter((b) => (0, r.alwaysValidSchema)(h, l[b]));
      if (g.length === 0 || v.length === g.length && (!h.opts.unevaluated || h.props === !0))
        return;
      const C = y.strictSchema && !y.allowMatchingProperties && m.properties, P = c.name("valid");
      h.props !== !0 && !(h.props instanceof t.Name) && (h.props = (0, i.evaluatedPropsToName)(c, h.props));
      const { props: S } = h;
      w();
      function w() {
        for (const b of g)
          C && f(b), h.allErrors ? _(b) : (c.var(P, !0), _(b), c.if(P));
      }
      function f(b) {
        for (const E in C)
          new RegExp(b).test(E) && (0, r.checkStrictMode)(h, `property ${E} matches pattern ${b} (use allowMatchingProperties)`);
      }
      function _(b) {
        c.forIn("key", d, (E) => {
          c.if((0, t._)`${(0, e.usePattern)(a, b)}.test(${E})`, () => {
            const A = v.includes(b);
            A || a.subschema({
              keyword: "patternProperties",
              schemaProp: b,
              dataProp: E,
              dataPropType: i.Type.Str
            }, P), h.opts.unevaluated && S !== !0 ? c.assign((0, t._)`${S}[${E}]`, !0) : !A && !h.allErrors && c.if((0, t.not)(P), () => c.break());
          });
        });
      }
    }
  };
  return Ds.default = s, Ds;
}
var xs = {}, kp;
function Ex() {
  if (kp) return xs;
  kp = 1, Object.defineProperty(xs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ Le(), t = {
    keyword: "not",
    schemaType: ["object", "boolean"],
    trackErrors: !0,
    code(r) {
      const { gen: i, schema: s, it: a } = r;
      if ((0, e.alwaysValidSchema)(a, s)) {
        r.fail();
        return;
      }
      const c = i.name("valid");
      r.subschema({
        keyword: "not",
        compositeRule: !0,
        createErrors: !1,
        allErrors: !1
      }, c), r.failResult(c, () => r.reset(), () => r.error());
    },
    error: { message: "must NOT be valid" }
  };
  return xs.default = t, xs;
}
var Ns = {}, $p;
function Ix() {
  if ($p) return Ns;
  $p = 1, Object.defineProperty(Ns, "__esModule", { value: !0 });
  const t = {
    keyword: "anyOf",
    schemaType: "array",
    trackErrors: !0,
    code: (/* @__PURE__ */ $r()).validateUnion,
    error: { message: "must match a schema in anyOf" }
  };
  return Ns.default = t, Ns;
}
var ks = {}, Mp;
function bx() {
  if (Mp) return ks;
  Mp = 1, Object.defineProperty(ks, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), i = {
    keyword: "oneOf",
    schemaType: "array",
    trackErrors: !0,
    error: {
      message: "must match exactly one schema in oneOf",
      params: ({ params: s }) => (0, e._)`{passingSchemas: ${s.passing}}`
    },
    code(s) {
      const { gen: a, schema: c, parentSchema: l, it: d } = s;
      if (!Array.isArray(c))
        throw new Error("ajv implementation error");
      if (d.opts.discriminator && l.discriminator)
        return;
      const m = c, h = a.let("valid", !1), y = a.let("passing", null), g = a.name("_valid");
      s.setParams({ passing: y }), a.block(v), s.result(h, () => s.reset(), () => s.error(!0));
      function v() {
        m.forEach((C, P) => {
          let S;
          (0, t.alwaysValidSchema)(d, C) ? a.var(g, !0) : S = s.subschema({
            keyword: "oneOf",
            schemaProp: P,
            compositeRule: !0
          }, g), P > 0 && a.if((0, e._)`${g} && ${h}`).assign(h, !1).assign(y, (0, e._)`[${y}, ${P}]`).else(), a.if(g, () => {
            a.assign(h, !0), a.assign(y, P), S && s.mergeEvaluated(S, e.Name);
          });
        });
      }
    }
  };
  return ks.default = i, ks;
}
var $s = {}, Lp;
function Sx() {
  if (Lp) return $s;
  Lp = 1, Object.defineProperty($s, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ Le(), t = {
    keyword: "allOf",
    schemaType: "array",
    code(r) {
      const { gen: i, schema: s, it: a } = r;
      if (!Array.isArray(s))
        throw new Error("ajv implementation error");
      const c = i.name("valid");
      s.forEach((l, d) => {
        if ((0, e.alwaysValidSchema)(a, l))
          return;
        const m = r.subschema({ keyword: "allOf", schemaProp: d }, c);
        r.ok(c), r.mergeEvaluated(m);
      });
    }
  };
  return $s.default = t, $s;
}
var Ms = {}, Fp;
function Cx() {
  if (Fp) return Ms;
  Fp = 1, Object.defineProperty(Ms, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ Le(), i = {
    keyword: "if",
    schemaType: ["object", "boolean"],
    trackErrors: !0,
    error: {
      message: ({ params: a }) => (0, e.str)`must match "${a.ifClause}" schema`,
      params: ({ params: a }) => (0, e._)`{failingKeyword: ${a.ifClause}}`
    },
    code(a) {
      const { gen: c, parentSchema: l, it: d } = a;
      l.then === void 0 && l.else === void 0 && (0, t.checkStrictMode)(d, '"if" without "then" and "else" is ignored');
      const m = s(d, "then"), h = s(d, "else");
      if (!m && !h)
        return;
      const y = c.let("valid", !0), g = c.name("_valid");
      if (v(), a.reset(), m && h) {
        const P = c.let("ifClause");
        a.setParams({ ifClause: P }), c.if(g, C("then", P), C("else", P));
      } else m ? c.if(g, C("then")) : c.if((0, e.not)(g), C("else"));
      a.pass(y, () => a.error(!0));
      function v() {
        const P = a.subschema({
          keyword: "if",
          compositeRule: !0,
          createErrors: !1,
          allErrors: !1
        }, g);
        a.mergeEvaluated(P);
      }
      function C(P, S) {
        return () => {
          const w = a.subschema({ keyword: P }, g);
          c.assign(y, g), a.mergeValidEvaluated(w, y), S ? c.assign(S, (0, e._)`${P}`) : a.setParams({ ifClause: P });
        };
      }
    }
  };
  function s(a, c) {
    const l = a.schema[c];
    return l !== void 0 && !(0, t.alwaysValidSchema)(a, l);
  }
  return Ms.default = i, Ms;
}
var Ls = {}, Up;
function Px() {
  if (Up) return Ls;
  Up = 1, Object.defineProperty(Ls, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ Le(), t = {
    keyword: ["then", "else"],
    schemaType: ["object", "boolean"],
    code({ keyword: r, parentSchema: i, it: s }) {
      i.if === void 0 && (0, e.checkStrictMode)(s, `"${r}" without "if" is ignored`);
    }
  };
  return Ls.default = t, Ls;
}
var qp;
function Tx() {
  if (qp) return Ss;
  qp = 1, Object.defineProperty(Ss, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ p_(), t = /* @__PURE__ */ px(), r = /* @__PURE__ */ m_(), i = /* @__PURE__ */ mx(), s = /* @__PURE__ */ gx(), a = /* @__PURE__ */ _x(), c = /* @__PURE__ */ vx(), l = /* @__PURE__ */ g_(), d = /* @__PURE__ */ yx(), m = /* @__PURE__ */ wx(), h = /* @__PURE__ */ Ex(), y = /* @__PURE__ */ Ix(), g = /* @__PURE__ */ bx(), v = /* @__PURE__ */ Sx(), C = /* @__PURE__ */ Cx(), P = /* @__PURE__ */ Px();
  function S(w = !1) {
    const f = [
      // any
      h.default,
      y.default,
      g.default,
      v.default,
      C.default,
      P.default,
      // object
      c.default,
      l.default,
      a.default,
      d.default,
      m.default
    ];
    return w ? f.push(t.default, i.default) : f.push(e.default, r.default), f.push(s.default), f;
  }
  return Ss.default = S, Ss;
}
var Fs = {}, Us = {}, zp;
function Ax() {
  if (zp) return Us;
  zp = 1, Object.defineProperty(Us, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), r = {
    keyword: "format",
    type: ["number", "string"],
    schemaType: "string",
    $data: !0,
    error: {
      message: ({ schemaCode: i }) => (0, e.str)`must match format "${i}"`,
      params: ({ schemaCode: i }) => (0, e._)`{format: ${i}}`
    },
    code(i, s) {
      const { gen: a, data: c, $data: l, schema: d, schemaCode: m, it: h } = i, { opts: y, errSchemaPath: g, schemaEnv: v, self: C } = h;
      if (!y.validateFormats)
        return;
      l ? P() : S();
      function P() {
        const w = a.scopeValue("formats", {
          ref: C.formats,
          code: y.code.formats
        }), f = a.const("fDef", (0, e._)`${w}[${m}]`), _ = a.let("fType"), b = a.let("format");
        a.if((0, e._)`typeof ${f} == "object" && !(${f} instanceof RegExp)`, () => a.assign(_, (0, e._)`${f}.type || "string"`).assign(b, (0, e._)`${f}.validate`), () => a.assign(_, (0, e._)`"string"`).assign(b, f)), i.fail$data((0, e.or)(E(), A()));
        function E() {
          return y.strictSchema === !1 ? e.nil : (0, e._)`${m} && !${b}`;
        }
        function A() {
          const R = v.$async ? (0, e._)`(${f}.async ? await ${b}(${c}) : ${b}(${c}))` : (0, e._)`${b}(${c})`, U = (0, e._)`(typeof ${b} == "function" ? ${R} : ${b}.test(${c}))`;
          return (0, e._)`${b} && ${b} !== true && ${_} === ${s} && !${U}`;
        }
      }
      function S() {
        const w = C.formats[d];
        if (!w) {
          E();
          return;
        }
        if (w === !0)
          return;
        const [f, _, b] = A(w);
        f === s && i.pass(R());
        function E() {
          if (y.strictSchema === !1) {
            C.logger.warn(U());
            return;
          }
          throw new Error(U());
          function U() {
            return `unknown format "${d}" ignored in schema at path "${g}"`;
          }
        }
        function A(U) {
          const Y = U instanceof RegExp ? (0, e.regexpCode)(U) : y.code.formats ? (0, e._)`${y.code.formats}${(0, e.getProperty)(d)}` : void 0, Q = a.scopeValue("formats", { key: d, ref: U, code: Y });
          return typeof U == "object" && !(U instanceof RegExp) ? [U.type || "string", U.validate, (0, e._)`${Q}.validate`] : ["string", U, Q];
        }
        function R() {
          if (typeof w == "object" && !(w instanceof RegExp) && w.async) {
            if (!v.$async)
              throw new Error("async format in sync schema");
            return (0, e._)`await ${b}(${c})`;
          }
          return typeof _ == "function" ? (0, e._)`${b}(${c})` : (0, e._)`${b}.test(${c})`;
        }
      }
    }
  };
  return Us.default = r, Us;
}
var jp;
function Ox() {
  if (jp) return Fs;
  jp = 1, Object.defineProperty(Fs, "__esModule", { value: !0 });
  const t = [(/* @__PURE__ */ Ax()).default];
  return Fs.default = t, Fs;
}
var Un = {}, Wp;
function Rx() {
  return Wp || (Wp = 1, Object.defineProperty(Un, "__esModule", { value: !0 }), Un.contentVocabulary = Un.metadataVocabulary = void 0, Un.metadataVocabulary = [
    "title",
    "description",
    "default",
    "deprecated",
    "readOnly",
    "writeOnly",
    "examples"
  ], Un.contentVocabulary = [
    "contentMediaType",
    "contentEncoding",
    "contentSchema"
  ]), Un;
}
var Bp;
function Dx() {
  if (Bp) return cs;
  Bp = 1, Object.defineProperty(cs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ tx(), t = /* @__PURE__ */ hx(), r = /* @__PURE__ */ Tx(), i = /* @__PURE__ */ Ox(), s = /* @__PURE__ */ Rx(), a = [
    e.default,
    t.default,
    (0, r.default)(),
    i.default,
    s.metadataVocabulary,
    s.contentVocabulary
  ];
  return cs.default = a, cs;
}
var qs = {}, zi = {}, Hp;
function xx() {
  if (Hp) return zi;
  Hp = 1, Object.defineProperty(zi, "__esModule", { value: !0 }), zi.DiscrError = void 0;
  var e;
  return (function(t) {
    t.Tag = "tag", t.Mapping = "mapping";
  })(e || (zi.DiscrError = e = {})), zi;
}
var Vp;
function Nx() {
  if (Vp) return qs;
  Vp = 1, Object.defineProperty(qs, "__esModule", { value: !0 });
  const e = /* @__PURE__ */ xe(), t = /* @__PURE__ */ xx(), r = /* @__PURE__ */ Cl(), i = /* @__PURE__ */ va(), s = /* @__PURE__ */ Le(), c = {
    keyword: "discriminator",
    type: "object",
    schemaType: "object",
    error: {
      message: ({ params: { discrError: l, tagName: d } }) => l === t.DiscrError.Tag ? `tag "${d}" must be string` : `value of tag "${d}" must be in oneOf`,
      params: ({ params: { discrError: l, tag: d, tagName: m } }) => (0, e._)`{error: ${l}, tag: ${m}, tagValue: ${d}}`
    },
    code(l) {
      const { gen: d, data: m, schema: h, parentSchema: y, it: g } = l, { oneOf: v } = y;
      if (!g.opts.discriminator)
        throw new Error("discriminator: requires discriminator option");
      const C = h.propertyName;
      if (typeof C != "string")
        throw new Error("discriminator: requires propertyName");
      if (h.mapping)
        throw new Error("discriminator: mapping is not supported");
      if (!v)
        throw new Error("discriminator: requires oneOf keyword");
      const P = d.let("valid", !1), S = d.const("tag", (0, e._)`${m}${(0, e.getProperty)(C)}`);
      d.if((0, e._)`typeof ${S} == "string"`, () => w(), () => l.error(!1, { discrError: t.DiscrError.Tag, tag: S, tagName: C })), l.ok(P);
      function w() {
        const b = _();
        d.if(!1);
        for (const E in b)
          d.elseIf((0, e._)`${S} === ${E}`), d.assign(P, f(b[E]));
        d.else(), l.error(!1, { discrError: t.DiscrError.Mapping, tag: S, tagName: C }), d.endIf();
      }
      function f(b) {
        const E = d.name("valid"), A = l.subschema({ keyword: "oneOf", schemaProp: b }, E);
        return l.mergeEvaluated(A, e.Name), E;
      }
      function _() {
        var b;
        const E = {}, A = U(y);
        let R = !0;
        for (let K = 0; K < v.length; K++) {
          let re = v[K];
          if (re?.$ref && !(0, s.schemaHasRulesButRef)(re, g.self.RULES)) {
            const se = re.$ref;
            if (re = r.resolveRef.call(g.self, g.schemaEnv.root, g.baseId, se), re instanceof r.SchemaEnv && (re = re.schema), re === void 0)
              throw new i.default(g.opts.uriResolver, g.baseId, se);
          }
          const ie = (b = re?.properties) === null || b === void 0 ? void 0 : b[C];
          if (typeof ie != "object")
            throw new Error(`discriminator: oneOf subschemas (or referenced schemas) must have "properties/${C}"`);
          R = R && (A || U(re)), Y(ie, K);
        }
        if (!R)
          throw new Error(`discriminator: "${C}" must be required`);
        return E;
        function U({ required: K }) {
          return Array.isArray(K) && K.includes(C);
        }
        function Y(K, re) {
          if (K.const)
            Q(K.const, re);
          else if (K.enum)
            for (const ie of K.enum)
              Q(ie, re);
          else
            throw new Error(`discriminator: "properties/${C}" must have "const" or "enum"`);
        }
        function Q(K, re) {
          if (typeof K != "string" || K in E)
            throw new Error(`discriminator: "${C}" values must be unique strings`);
          E[K] = re;
        }
      }
    }
  };
  return qs.default = c, qs;
}
const kx = "http://json-schema.org/draft-07/schema#", $x = "http://json-schema.org/draft-07/schema#", Mx = "Core schema meta-schema", Lx = { schemaArray: { type: "array", minItems: 1, items: { $ref: "#" } }, nonNegativeInteger: { type: "integer", minimum: 0 }, nonNegativeIntegerDefault0: { allOf: [{ $ref: "#/definitions/nonNegativeInteger" }, { default: 0 }] }, simpleTypes: { enum: ["array", "boolean", "integer", "null", "number", "object", "string"] }, stringArray: { type: "array", items: { type: "string" }, uniqueItems: !0, default: [] } }, Fx = ["object", "boolean"], Ux = { $id: { type: "string", format: "uri-reference" }, $schema: { type: "string", format: "uri" }, $ref: { type: "string", format: "uri-reference" }, $comment: { type: "string" }, title: { type: "string" }, description: { type: "string" }, default: !0, readOnly: { type: "boolean", default: !1 }, examples: { type: "array", items: !0 }, multipleOf: { type: "number", exclusiveMinimum: 0 }, maximum: { type: "number" }, exclusiveMaximum: { type: "number" }, minimum: { type: "number" }, exclusiveMinimum: { type: "number" }, maxLength: { $ref: "#/definitions/nonNegativeInteger" }, minLength: { $ref: "#/definitions/nonNegativeIntegerDefault0" }, pattern: { type: "string", format: "regex" }, additionalItems: { $ref: "#" }, items: { anyOf: [{ $ref: "#" }, { $ref: "#/definitions/schemaArray" }], default: !0 }, maxItems: { $ref: "#/definitions/nonNegativeInteger" }, minItems: { $ref: "#/definitions/nonNegativeIntegerDefault0" }, uniqueItems: { type: "boolean", default: !1 }, contains: { $ref: "#" }, maxProperties: { $ref: "#/definitions/nonNegativeInteger" }, minProperties: { $ref: "#/definitions/nonNegativeIntegerDefault0" }, required: { $ref: "#/definitions/stringArray" }, additionalProperties: { $ref: "#" }, definitions: { type: "object", additionalProperties: { $ref: "#" }, default: {} }, properties: { type: "object", additionalProperties: { $ref: "#" }, default: {} }, patternProperties: { type: "object", additionalProperties: { $ref: "#" }, propertyNames: { format: "regex" }, default: {} }, dependencies: { type: "object", additionalProperties: { anyOf: [{ $ref: "#" }, { $ref: "#/definitions/stringArray" }] } }, propertyNames: { $ref: "#" }, const: !0, enum: { type: "array", items: !0, minItems: 1, uniqueItems: !0 }, type: { anyOf: [{ $ref: "#/definitions/simpleTypes" }, { type: "array", items: { $ref: "#/definitions/simpleTypes" }, minItems: 1, uniqueItems: !0 }] }, format: { type: "string" }, contentMediaType: { type: "string" }, contentEncoding: { type: "string" }, if: { $ref: "#" }, then: { $ref: "#" }, else: { $ref: "#" }, allOf: { $ref: "#/definitions/schemaArray" }, anyOf: { $ref: "#/definitions/schemaArray" }, oneOf: { $ref: "#/definitions/schemaArray" }, not: { $ref: "#" } }, qx = {
  $schema: kx,
  $id: $x,
  title: Mx,
  definitions: Lx,
  type: Fx,
  properties: Ux,
  default: !0
};
var Gp;
function __() {
  return Gp || (Gp = 1, (function(e, t) {
    Object.defineProperty(t, "__esModule", { value: !0 }), t.MissingRefError = t.ValidationError = t.CodeGen = t.Name = t.nil = t.stringify = t.str = t._ = t.KeywordCxt = t.Ajv = void 0;
    const r = /* @__PURE__ */ XD(), i = /* @__PURE__ */ Dx(), s = /* @__PURE__ */ Nx(), a = qx, c = ["/properties"], l = "http://json-schema.org/draft-07/schema";
    class d extends r.default {
      _addVocabularies() {
        super._addVocabularies(), i.default.forEach((C) => this.addVocabulary(C)), this.opts.discriminator && this.addKeyword(s.default);
      }
      _addDefaultMetaSchema() {
        if (super._addDefaultMetaSchema(), !this.opts.meta)
          return;
        const C = this.opts.$data ? this.$dataMetaSchema(a, c) : a;
        this.addMetaSchema(C, l, !1), this.refs["http://json-schema.org/schema"] = l;
      }
      defaultMeta() {
        return this.opts.defaultMeta = super.defaultMeta() || (this.getSchema(l) ? l : void 0);
      }
    }
    t.Ajv = d, e.exports = t = d, e.exports.Ajv = d, Object.defineProperty(t, "__esModule", { value: !0 }), t.default = d;
    var m = /* @__PURE__ */ _a();
    Object.defineProperty(t, "KeywordCxt", { enumerable: !0, get: function() {
      return m.KeywordCxt;
    } });
    var h = /* @__PURE__ */ xe();
    Object.defineProperty(t, "_", { enumerable: !0, get: function() {
      return h._;
    } }), Object.defineProperty(t, "str", { enumerable: !0, get: function() {
      return h.str;
    } }), Object.defineProperty(t, "stringify", { enumerable: !0, get: function() {
      return h.stringify;
    } }), Object.defineProperty(t, "nil", { enumerable: !0, get: function() {
      return h.nil;
    } }), Object.defineProperty(t, "Name", { enumerable: !0, get: function() {
      return h.Name;
    } }), Object.defineProperty(t, "CodeGen", { enumerable: !0, get: function() {
      return h.CodeGen;
    } });
    var y = /* @__PURE__ */ Sl();
    Object.defineProperty(t, "ValidationError", { enumerable: !0, get: function() {
      return y.default;
    } });
    var g = /* @__PURE__ */ va();
    Object.defineProperty(t, "MissingRefError", { enumerable: !0, get: function() {
      return g.default;
    } });
  })(ns, ns.exports)), ns.exports;
}
var zx = /* @__PURE__ */ __();
const jx = /* @__PURE__ */ Il(zx);
var zs = { exports: {} }, ru = {}, Kp;
function Wx() {
  return Kp || (Kp = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.formatNames = e.fastFormats = e.fullFormats = void 0;
    function t(K, re) {
      return { validate: K, compare: re };
    }
    e.fullFormats = {
      // date: http://tools.ietf.org/html/rfc3339#section-5.6
      date: t(a, c),
      // date-time: http://tools.ietf.org/html/rfc3339#section-5.6
      time: t(d(!0), m),
      "date-time": t(g(!0), v),
      "iso-time": t(d(), h),
      "iso-date-time": t(g(), C),
      // duration: https://tools.ietf.org/html/rfc3339#appendix-A
      duration: /^P(?!$)((\d+Y)?(\d+M)?(\d+D)?(T(?=\d)(\d+H)?(\d+M)?(\d+S)?)?|(\d+W)?)$/,
      uri: w,
      "uri-reference": /^(?:[a-z][a-z0-9+\-.]*:)?(?:\/?\/(?:(?:[a-z0-9\-._~!$&'()*+,;=:]|%[0-9a-f]{2})*@)?(?:\[(?:(?:(?:(?:[0-9a-f]{1,4}:){6}|::(?:[0-9a-f]{1,4}:){5}|(?:[0-9a-f]{1,4})?::(?:[0-9a-f]{1,4}:){4}|(?:(?:[0-9a-f]{1,4}:){0,1}[0-9a-f]{1,4})?::(?:[0-9a-f]{1,4}:){3}|(?:(?:[0-9a-f]{1,4}:){0,2}[0-9a-f]{1,4})?::(?:[0-9a-f]{1,4}:){2}|(?:(?:[0-9a-f]{1,4}:){0,3}[0-9a-f]{1,4})?::[0-9a-f]{1,4}:|(?:(?:[0-9a-f]{1,4}:){0,4}[0-9a-f]{1,4})?::)(?:[0-9a-f]{1,4}:[0-9a-f]{1,4}|(?:(?:25[0-5]|2[0-4]\d|[01]?\d\d?)\.){3}(?:25[0-5]|2[0-4]\d|[01]?\d\d?))|(?:(?:[0-9a-f]{1,4}:){0,5}[0-9a-f]{1,4})?::[0-9a-f]{1,4}|(?:(?:[0-9a-f]{1,4}:){0,6}[0-9a-f]{1,4})?::)|[Vv][0-9a-f]+\.[a-z0-9\-._~!$&'()*+,;=:]+)\]|(?:(?:25[0-5]|2[0-4]\d|[01]?\d\d?)\.){3}(?:25[0-5]|2[0-4]\d|[01]?\d\d?)|(?:[a-z0-9\-._~!$&'"()*+,;=]|%[0-9a-f]{2})*)(?::\d*)?(?:\/(?:[a-z0-9\-._~!$&'"()*+,;=:@]|%[0-9a-f]{2})*)*|\/(?:(?:[a-z0-9\-._~!$&'"()*+,;=:@]|%[0-9a-f]{2})+(?:\/(?:[a-z0-9\-._~!$&'"()*+,;=:@]|%[0-9a-f]{2})*)*)?|(?:[a-z0-9\-._~!$&'"()*+,;=:@]|%[0-9a-f]{2})+(?:\/(?:[a-z0-9\-._~!$&'"()*+,;=:@]|%[0-9a-f]{2})*)*)?(?:\?(?:[a-z0-9\-._~!$&'"()*+,;=:@/?]|%[0-9a-f]{2})*)?(?:#(?:[a-z0-9\-._~!$&'"()*+,;=:@/?]|%[0-9a-f]{2})*)?$/i,
      // uri-template: https://tools.ietf.org/html/rfc6570
      "uri-template": /^(?:(?:[^\x00-\x20"'<>%\\^`{|}]|%[0-9a-f]{2})|\{[+#./;?&=,!@|]?(?:[a-z0-9_]|%[0-9a-f]{2})+(?::[1-9][0-9]{0,3}|\*)?(?:,(?:[a-z0-9_]|%[0-9a-f]{2})+(?::[1-9][0-9]{0,3}|\*)?)*\})*$/i,
      // For the source: https://gist.github.com/dperini/729294
      // For test cases: https://mathiasbynens.be/demo/url-regex
      url: /^(?:https?|ftp):\/\/(?:\S+(?::\S*)?@)?(?:(?!(?:10|127)(?:\.\d{1,3}){3})(?!(?:169\.254|192\.168)(?:\.\d{1,3}){2})(?!172\.(?:1[6-9]|2\d|3[0-1])(?:\.\d{1,3}){2})(?:[1-9]\d?|1\d\d|2[01]\d|22[0-3])(?:\.(?:1?\d{1,2}|2[0-4]\d|25[0-5])){2}(?:\.(?:[1-9]\d?|1\d\d|2[0-4]\d|25[0-4]))|(?:(?:[a-z0-9\u{00a1}-\u{ffff}]+-)*[a-z0-9\u{00a1}-\u{ffff}]+)(?:\.(?:[a-z0-9\u{00a1}-\u{ffff}]+-)*[a-z0-9\u{00a1}-\u{ffff}]+)*(?:\.(?:[a-z\u{00a1}-\u{ffff}]{2,})))(?::\d{2,5})?(?:\/[^\s]*)?$/iu,
      email: /^[a-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/i,
      hostname: /^(?=.{1,253}\.?$)[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\.[a-z0-9](?:[-0-9a-z]{0,61}[0-9a-z])?)*\.?$/i,
      // optimized https://www.safaribooksonline.com/library/view/regular-expressions-cookbook/9780596802837/ch07s16.html
      ipv4: /^(?:(?:25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)\.){3}(?:25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)$/,
      ipv6: /^((([0-9a-f]{1,4}:){7}([0-9a-f]{1,4}|:))|(([0-9a-f]{1,4}:){6}(:[0-9a-f]{1,4}|((25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3})|:))|(([0-9a-f]{1,4}:){5}(((:[0-9a-f]{1,4}){1,2})|:((25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3})|:))|(([0-9a-f]{1,4}:){4}(((:[0-9a-f]{1,4}){1,3})|((:[0-9a-f]{1,4})?:((25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}))|:))|(([0-9a-f]{1,4}:){3}(((:[0-9a-f]{1,4}){1,4})|((:[0-9a-f]{1,4}){0,2}:((25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}))|:))|(([0-9a-f]{1,4}:){2}(((:[0-9a-f]{1,4}){1,5})|((:[0-9a-f]{1,4}){0,3}:((25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}))|:))|(([0-9a-f]{1,4}:){1}(((:[0-9a-f]{1,4}){1,6})|((:[0-9a-f]{1,4}){0,4}:((25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}))|:))|(:(((:[0-9a-f]{1,4}){1,7})|((:[0-9a-f]{1,4}){0,5}:((25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}))|:)))$/i,
      regex: Q,
      // uuid: http://tools.ietf.org/html/rfc4122
      uuid: /^(?:urn:uuid:)?[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/i,
      // JSON-pointer: https://tools.ietf.org/html/rfc6901
      // uri fragment: https://tools.ietf.org/html/rfc3986#appendix-A
      "json-pointer": /^(?:\/(?:[^~/]|~0|~1)*)*$/,
      "json-pointer-uri-fragment": /^#(?:\/(?:[a-z0-9_\-.!$&'()*+,;:=@]|%[0-9a-f]{2}|~0|~1)*)*$/i,
      // relative JSON-pointer: http://tools.ietf.org/html/draft-luff-relative-json-pointer-00
      "relative-json-pointer": /^(?:0|[1-9][0-9]*)(?:#|(?:\/(?:[^~/]|~0|~1)*)*)$/,
      // the following formats are used by the openapi specification: https://spec.openapis.org/oas/v3.0.0#data-types
      // byte: https://github.com/miguelmota/is-base64
      byte: _,
      // signed 32 bit integer
      int32: { type: "number", validate: A },
      // signed 64 bit integer
      int64: { type: "number", validate: R },
      // C-type float
      float: { type: "number", validate: U },
      // C-type double
      double: { type: "number", validate: U },
      // hint to the UI to hide input strings
      password: !0,
      // unchecked string payload
      binary: !0
    }, e.fastFormats = {
      ...e.fullFormats,
      date: t(/^\d\d\d\d-[0-1]\d-[0-3]\d$/, c),
      time: t(/^(?:[0-2]\d:[0-5]\d:[0-5]\d|23:59:60)(?:\.\d+)?(?:z|[+-]\d\d(?::?\d\d)?)$/i, m),
      "date-time": t(/^\d\d\d\d-[0-1]\d-[0-3]\dt(?:[0-2]\d:[0-5]\d:[0-5]\d|23:59:60)(?:\.\d+)?(?:z|[+-]\d\d(?::?\d\d)?)$/i, v),
      "iso-time": t(/^(?:[0-2]\d:[0-5]\d:[0-5]\d|23:59:60)(?:\.\d+)?(?:z|[+-]\d\d(?::?\d\d)?)?$/i, h),
      "iso-date-time": t(/^\d\d\d\d-[0-1]\d-[0-3]\d[t\s](?:[0-2]\d:[0-5]\d:[0-5]\d|23:59:60)(?:\.\d+)?(?:z|[+-]\d\d(?::?\d\d)?)?$/i, C),
      // uri: https://github.com/mafintosh/is-my-json-valid/blob/master/formats.js
      uri: /^(?:[a-z][a-z0-9+\-.]*:)(?:\/?\/)?[^\s]*$/i,
      "uri-reference": /^(?:(?:[a-z][a-z0-9+\-.]*:)?\/?\/)?(?:[^\\\s#][^\s#]*)?(?:#[^\\\s]*)?$/i,
      // email (sources from jsen validator):
      // http://stackoverflow.com/questions/201323/using-a-regular-expression-to-validate-an-email-address#answer-8829363
      // http://www.w3.org/TR/html5/forms.html#valid-e-mail-address (search for 'wilful violation')
      email: /^[a-z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)*$/i
    }, e.formatNames = Object.keys(e.fullFormats);
    function r(K) {
      return K % 4 === 0 && (K % 100 !== 0 || K % 400 === 0);
    }
    const i = /^(\d\d\d\d)-(\d\d)-(\d\d)$/, s = [0, 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    function a(K) {
      const re = i.exec(K);
      if (!re)
        return !1;
      const ie = +re[1], se = +re[2], _e = +re[3];
      return se >= 1 && se <= 12 && _e >= 1 && _e <= (se === 2 && r(ie) ? 29 : s[se]);
    }
    function c(K, re) {
      if (K && re)
        return K > re ? 1 : K < re ? -1 : 0;
    }
    const l = /^(\d\d):(\d\d):(\d\d(?:\.\d+)?)(z|([+-])(\d\d)(?::?(\d\d))?)?$/i;
    function d(K) {
      return function(ie) {
        const se = l.exec(ie);
        if (!se)
          return !1;
        const _e = +se[1], qe = +se[2], Ge = +se[3], Pe = se[4], ct = se[5] === "-" ? -1 : 1, te = +(se[6] || 0), q = +(se[7] || 0);
        if (te > 23 || q > 59 || K && !Pe)
          return !1;
        if (_e <= 23 && qe <= 59 && Ge < 60)
          return !0;
        const G = qe - q * ct, z = _e - te * ct - (G < 0 ? 1 : 0);
        return (z === 23 || z === -1) && (G === 59 || G === -1) && Ge < 61;
      };
    }
    function m(K, re) {
      if (!(K && re))
        return;
      const ie = (/* @__PURE__ */ new Date("2020-01-01T" + K)).valueOf(), se = (/* @__PURE__ */ new Date("2020-01-01T" + re)).valueOf();
      if (ie && se)
        return ie - se;
    }
    function h(K, re) {
      if (!(K && re))
        return;
      const ie = l.exec(K), se = l.exec(re);
      if (ie && se)
        return K = ie[1] + ie[2] + ie[3], re = se[1] + se[2] + se[3], K > re ? 1 : K < re ? -1 : 0;
    }
    const y = /t|\s/i;
    function g(K) {
      const re = d(K);
      return function(se) {
        const _e = se.split(y);
        return _e.length === 2 && a(_e[0]) && re(_e[1]);
      };
    }
    function v(K, re) {
      if (!(K && re))
        return;
      const ie = new Date(K).valueOf(), se = new Date(re).valueOf();
      if (ie && se)
        return ie - se;
    }
    function C(K, re) {
      if (!(K && re))
        return;
      const [ie, se] = K.split(y), [_e, qe] = re.split(y), Ge = c(ie, _e);
      if (Ge !== void 0)
        return Ge || m(se, qe);
    }
    const P = /\/|:/, S = /^(?:[a-z][a-z0-9+\-.]*:)(?:\/?\/(?:(?:[a-z0-9\-._~!$&'()*+,;=:]|%[0-9a-f]{2})*@)?(?:\[(?:(?:(?:(?:[0-9a-f]{1,4}:){6}|::(?:[0-9a-f]{1,4}:){5}|(?:[0-9a-f]{1,4})?::(?:[0-9a-f]{1,4}:){4}|(?:(?:[0-9a-f]{1,4}:){0,1}[0-9a-f]{1,4})?::(?:[0-9a-f]{1,4}:){3}|(?:(?:[0-9a-f]{1,4}:){0,2}[0-9a-f]{1,4})?::(?:[0-9a-f]{1,4}:){2}|(?:(?:[0-9a-f]{1,4}:){0,3}[0-9a-f]{1,4})?::[0-9a-f]{1,4}:|(?:(?:[0-9a-f]{1,4}:){0,4}[0-9a-f]{1,4})?::)(?:[0-9a-f]{1,4}:[0-9a-f]{1,4}|(?:(?:25[0-5]|2[0-4]\d|[01]?\d\d?)\.){3}(?:25[0-5]|2[0-4]\d|[01]?\d\d?))|(?:(?:[0-9a-f]{1,4}:){0,5}[0-9a-f]{1,4})?::[0-9a-f]{1,4}|(?:(?:[0-9a-f]{1,4}:){0,6}[0-9a-f]{1,4})?::)|[Vv][0-9a-f]+\.[a-z0-9\-._~!$&'()*+,;=:]+)\]|(?:(?:25[0-5]|2[0-4]\d|[01]?\d\d?)\.){3}(?:25[0-5]|2[0-4]\d|[01]?\d\d?)|(?:[a-z0-9\-._~!$&'()*+,;=]|%[0-9a-f]{2})*)(?::\d*)?(?:\/(?:[a-z0-9\-._~!$&'()*+,;=:@]|%[0-9a-f]{2})*)*|\/(?:(?:[a-z0-9\-._~!$&'()*+,;=:@]|%[0-9a-f]{2})+(?:\/(?:[a-z0-9\-._~!$&'()*+,;=:@]|%[0-9a-f]{2})*)*)?|(?:[a-z0-9\-._~!$&'()*+,;=:@]|%[0-9a-f]{2})+(?:\/(?:[a-z0-9\-._~!$&'()*+,;=:@]|%[0-9a-f]{2})*)*)(?:\?(?:[a-z0-9\-._~!$&'()*+,;=:@/?]|%[0-9a-f]{2})*)?(?:#(?:[a-z0-9\-._~!$&'()*+,;=:@/?]|%[0-9a-f]{2})*)?$/i;
    function w(K) {
      return P.test(K) && S.test(K);
    }
    const f = /^(?:[A-Za-z0-9+/]{4})*(?:[A-Za-z0-9+/]{2}==|[A-Za-z0-9+/]{3}=)?$/gm;
    function _(K) {
      return f.lastIndex = 0, f.test(K);
    }
    const b = -2147483648, E = 2 ** 31 - 1;
    function A(K) {
      return Number.isInteger(K) && K <= E && K >= b;
    }
    function R(K) {
      return Number.isInteger(K);
    }
    function U() {
      return !0;
    }
    const Y = /[^\\]\\Z/;
    function Q(K) {
      if (Y.test(K))
        return !1;
      try {
        return new RegExp(K), !0;
      } catch {
        return !1;
      }
    }
  })(ru)), ru;
}
var nu = {}, Zp;
function Bx() {
  return Zp || (Zp = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.formatLimitDefinition = void 0;
    const t = /* @__PURE__ */ __(), r = /* @__PURE__ */ xe(), i = r.operators, s = {
      formatMaximum: { okStr: "<=", ok: i.LTE, fail: i.GT },
      formatMinimum: { okStr: ">=", ok: i.GTE, fail: i.LT },
      formatExclusiveMaximum: { okStr: "<", ok: i.LT, fail: i.GTE },
      formatExclusiveMinimum: { okStr: ">", ok: i.GT, fail: i.LTE }
    }, a = {
      message: ({ keyword: l, schemaCode: d }) => (0, r.str)`should be ${s[l].okStr} ${d}`,
      params: ({ keyword: l, schemaCode: d }) => (0, r._)`{comparison: ${s[l].okStr}, limit: ${d}}`
    };
    e.formatLimitDefinition = {
      keyword: Object.keys(s),
      type: "string",
      schemaType: "string",
      $data: !0,
      error: a,
      code(l) {
        const { gen: d, data: m, schemaCode: h, keyword: y, it: g } = l, { opts: v, self: C } = g;
        if (!v.validateFormats)
          return;
        const P = new t.KeywordCxt(g, C.RULES.all.format.definition, "format");
        P.$data ? S() : w();
        function S() {
          const _ = d.scopeValue("formats", {
            ref: C.formats,
            code: v.code.formats
          }), b = d.const("fmt", (0, r._)`${_}[${P.schemaCode}]`);
          l.fail$data((0, r.or)((0, r._)`typeof ${b} != "object"`, (0, r._)`${b} instanceof RegExp`, (0, r._)`typeof ${b}.compare != "function"`, f(b)));
        }
        function w() {
          const _ = P.schema, b = C.formats[_];
          if (!b || b === !0)
            return;
          if (typeof b != "object" || b instanceof RegExp || typeof b.compare != "function")
            throw new Error(`"${y}": format "${_}" does not define "compare" function`);
          const E = d.scopeValue("formats", {
            key: _,
            ref: b,
            code: v.code.formats ? (0, r._)`${v.code.formats}${(0, r.getProperty)(_)}` : void 0
          });
          l.fail$data(f(E));
        }
        function f(_) {
          return (0, r._)`${_}.compare(${m}, ${h}) ${s[y].fail} 0`;
        }
      },
      dependencies: ["format"]
    };
    const c = (l) => (l.addKeyword(e.formatLimitDefinition), l);
    e.default = c;
  })(nu)), nu;
}
var Yp;
function Hx() {
  return Yp || (Yp = 1, (function(e, t) {
    Object.defineProperty(t, "__esModule", { value: !0 });
    const r = Wx(), i = Bx(), s = /* @__PURE__ */ xe(), a = new s.Name("fullFormats"), c = new s.Name("fastFormats"), l = (m, h = { keywords: !0 }) => {
      if (Array.isArray(h))
        return d(m, h, r.fullFormats, a), m;
      const [y, g] = h.mode === "fast" ? [r.fastFormats, c] : [r.fullFormats, a], v = h.formats || r.formatNames;
      return d(m, v, y, g), h.keywords && (0, i.default)(m), m;
    };
    l.get = (m, h = "full") => {
      const g = (h === "fast" ? r.fastFormats : r.fullFormats)[m];
      if (!g)
        throw new Error(`Unknown format "${m}"`);
      return g;
    };
    function d(m, h, y, g) {
      var v, C;
      (v = (C = m.opts.code).formats) !== null && v !== void 0 || (C.formats = (0, s._)`require("ajv-formats/dist/formats").${g}`);
      for (const P of h)
        m.addFormat(P, y[P]);
    }
    e.exports = t = l, Object.defineProperty(t, "__esModule", { value: !0 }), t.default = l;
  })(zs, zs.exports)), zs.exports;
}
var Vx = Hx();
const Gx = /* @__PURE__ */ Il(Vx);
function Kx() {
  const e = new jx({
    strict: !1,
    validateFormats: !0,
    validateSchema: !1,
    allErrors: !0
  });
  return Gx(e), e;
}
class Zx {
  /**
   * Create an AJV validator
   *
   * @param ajv - Optional pre-configured AJV instance. If not provided, a default instance will be created.
   *
   * @example
   * ```typescript
   * // Use default configuration (recommended for most cases)
   * import { AjvJsonSchemaValidator } from '@modelcontextprotocol/sdk/validation/ajv';
   * const validator = new AjvJsonSchemaValidator();
   *
   * // Or provide custom AJV instance for advanced configuration
   * import { Ajv } from 'ajv';
   * import addFormats from 'ajv-formats';
   *
   * const ajv = new Ajv({ validateFormats: true });
   * addFormats(ajv);
   * const validator = new AjvJsonSchemaValidator(ajv);
   * ```
   */
  constructor(t) {
    this._ajv = t ?? Kx();
  }
  /**
   * Create a validator for the given JSON Schema
   *
   * The validator is compiled once and can be reused multiple times.
   * If the schema has an $id, it will be cached by AJV automatically.
   *
   * @param schema - Standard JSON Schema object
   * @returns A validator function that validates input data
   */
  getValidator(t) {
    const r = "$id" in t && typeof t.$id == "string" ? this._ajv.getSchema(t.$id) ?? this._ajv.compile(t) : this._ajv.compile(t);
    return (i) => r(i) ? {
      valid: !0,
      data: i,
      errorMessage: void 0
    } : {
      valid: !1,
      data: void 0,
      errorMessage: this._ajv.errorsText(r.errors)
    };
  }
}
class Yx {
  constructor(t) {
    this._client = t;
  }
  /**
   * Calls a tool and returns an AsyncGenerator that yields response messages.
   * The generator is guaranteed to end with either a 'result' or 'error' message.
   *
   * This method provides streaming access to tool execution, allowing you to
   * observe intermediate task status updates for long-running tool calls.
   * Automatically validates structured output if the tool has an outputSchema.
   *
   * @example
   * ```typescript
   * const stream = client.experimental.tasks.callToolStream({ name: 'myTool', arguments: {} });
   * for await (const message of stream) {
   *   switch (message.type) {
   *     case 'taskCreated':
   *       console.log('Tool execution started:', message.task.taskId);
   *       break;
   *     case 'taskStatus':
   *       console.log('Tool status:', message.task.status);
   *       break;
   *     case 'result':
   *       console.log('Tool result:', message.result);
   *       break;
   *     case 'error':
   *       console.error('Tool error:', message.error);
   *       break;
   *   }
   * }
   * ```
   *
   * @param params - Tool call parameters (name and arguments)
   * @param resultSchema - Zod schema for validating the result (defaults to CallToolResultSchema)
   * @param options - Optional request options (timeout, signal, task creation params, etc.)
   * @returns AsyncGenerator that yields ResponseMessage objects
   *
   * @experimental
   */
  async *callToolStream(t, r = pa, i) {
    const s = this._client, a = {
      ...i,
      // We check if the tool is known to be a task during auto-configuration, but assume
      // the caller knows what they're doing if they pass this explicitly
      task: i?.task ?? (s.isToolTask(t.name) ? {} : void 0)
    }, c = s.requestStream({ method: "tools/call", params: t }, r, a), l = s.getToolOutputValidator(t.name);
    for await (const d of c) {
      if (d.type === "result" && l) {
        const m = d.result;
        if (!m.structuredContent && !m.isError) {
          yield {
            type: "error",
            error: new Ee(Se.InvalidRequest, `Tool ${t.name} has an output schema but did not return structured content`)
          };
          return;
        }
        if (m.structuredContent)
          try {
            const h = l(m.structuredContent);
            if (!h.valid) {
              yield {
                type: "error",
                error: new Ee(Se.InvalidParams, `Structured content does not match the tool's output schema: ${h.errorMessage}`)
              };
              return;
            }
          } catch (h) {
            if (h instanceof Ee) {
              yield { type: "error", error: h };
              return;
            }
            yield {
              type: "error",
              error: new Ee(Se.InvalidParams, `Failed to validate structured content: ${h instanceof Error ? h.message : String(h)}`)
            };
            return;
          }
      }
      yield d;
    }
  }
  /**
   * Gets the current status of a task.
   *
   * @param taskId - The task identifier
   * @param options - Optional request options
   * @returns The task status
   *
   * @experimental
   */
  async getTask(t, r) {
    return this._client.getTask({ taskId: t }, r);
  }
  /**
   * Retrieves the result of a completed task.
   *
   * @param taskId - The task identifier
   * @param resultSchema - Zod schema for validating the result
   * @param options - Optional request options
   * @returns The task result
   *
   * @experimental
   */
  async getTaskResult(t, r, i) {
    return this._client.getTaskResult({ taskId: t }, r, i);
  }
  /**
   * Lists tasks with optional pagination.
   *
   * @param cursor - Optional pagination cursor
   * @param options - Optional request options
   * @returns List of tasks with optional next cursor
   *
   * @experimental
   */
  async listTasks(t, r) {
    return this._client.listTasks(t ? { cursor: t } : void 0, r);
  }
  /**
   * Cancels a running task.
   *
   * @param taskId - The task identifier
   * @param options - Optional request options
   *
   * @experimental
   */
  async cancelTask(t, r) {
    return this._client.cancelTask({ taskId: t }, r);
  }
  /**
   * Sends a request and returns an AsyncGenerator that yields response messages.
   * The generator is guaranteed to end with either a 'result' or 'error' message.
   *
   * This method provides streaming access to request processing, allowing you to
   * observe intermediate task status updates for task-augmented requests.
   *
   * @param request - The request to send
   * @param resultSchema - Zod schema for validating the result
   * @param options - Optional request options (timeout, signal, task creation params, etc.)
   * @returns AsyncGenerator that yields ResponseMessage objects
   *
   * @experimental
   */
  requestStream(t, r, i) {
    return this._client.requestStream(t, r, i);
  }
}
function Jx(e, t, r) {
  if (!e)
    throw new Error(`${r} does not support task creation (required for ${t})`);
  switch (t) {
    case "tools/call":
      if (!e.tools?.call)
        throw new Error(`${r} does not support task creation for tools/call (required for ${t})`);
      break;
  }
}
function Xx(e, t, r) {
  if (!e)
    throw new Error(`${r} does not support task creation (required for ${t})`);
  switch (t) {
    case "sampling/createMessage":
      if (!e.sampling?.createMessage)
        throw new Error(`${r} does not support task creation for sampling/createMessage (required for ${t})`);
      break;
    case "elicitation/create":
      if (!e.elicitation?.create)
        throw new Error(`${r} does not support task creation for elicitation/create (required for ${t})`);
      break;
  }
}
function Vs(e, t) {
  if (!(!e || t === null || typeof t != "object")) {
    if (e.type === "object" && e.properties && typeof e.properties == "object") {
      const r = t, i = e.properties;
      for (const s of Object.keys(i)) {
        const a = i[s];
        r[s] === void 0 && Object.prototype.hasOwnProperty.call(a, "default") && (r[s] = a.default), r[s] !== void 0 && Vs(a, r[s]);
      }
    }
    if (Array.isArray(e.anyOf))
      for (const r of e.anyOf)
        typeof r != "boolean" && Vs(r, t);
    if (Array.isArray(e.oneOf))
      for (const r of e.oneOf)
        typeof r != "boolean" && Vs(r, t);
  }
}
function Qx(e) {
  if (!e)
    return { supportsFormMode: !1, supportsUrlMode: !1 };
  const t = e.form !== void 0, r = e.url !== void 0;
  return { supportsFormMode: t || !t && !r, supportsUrlMode: r };
}
class eN extends $D {
  /**
   * Initializes this client with the given name and version information.
   */
  constructor(t, r) {
    super(r), this._clientInfo = t, this._cachedToolOutputValidators = /* @__PURE__ */ new Map(), this._cachedKnownTaskTools = /* @__PURE__ */ new Set(), this._cachedRequiredTaskTools = /* @__PURE__ */ new Set(), this._listChangedDebounceTimers = /* @__PURE__ */ new Map(), this._capabilities = r?.capabilities ?? {}, this._jsonSchemaValidator = r?.jsonSchemaValidator ?? new Zx(), r?.listChanged && (this._pendingListChangedConfig = r.listChanged);
  }
  /**
   * Set up handlers for list changed notifications based on config and server capabilities.
   * This should only be called after initialization when server capabilities are known.
   * Handlers are silently skipped if the server doesn't advertise the corresponding listChanged capability.
   * @internal
   */
  _setupListChangedHandlers(t) {
    t.tools && this._serverCapabilities?.tools?.listChanged && this._setupListChangedHandler("tools", r_, t.tools, async () => (await this.listTools()).tools), t.prompts && this._serverCapabilities?.prompts?.listChanged && this._setupListChangedHandler("prompts", Qg, t.prompts, async () => (await this.listPrompts()).prompts), t.resources && this._serverCapabilities?.resources?.listChanged && this._setupListChangedHandler("resources", Yg, t.resources, async () => (await this.listResources()).resources);
  }
  /**
   * Access experimental features.
   *
   * WARNING: These APIs are experimental and may change without notice.
   *
   * @experimental
   */
  get experimental() {
    return this._experimental || (this._experimental = {
      tasks: new Yx(this)
    }), this._experimental;
  }
  /**
   * Registers new capabilities. This can only be called before connecting to a transport.
   *
   * The new capabilities will be merged with any existing capabilities previously given (e.g., at initialization).
   */
  registerCapabilities(t) {
    if (this.transport)
      throw new Error("Cannot register capabilities after connecting to transport");
    this._capabilities = MD(this._capabilities, t);
  }
  /**
   * Override request handler registration to enforce client-side validation for elicitation.
   */
  setRequestHandler(t, r) {
    const s = Sg(t)?.method;
    if (!s)
      throw new Error("Schema is missing a method literal");
    let a;
    if (la(s)) {
      const l = s;
      a = l._zod?.def?.value ?? l.value;
    } else {
      const l = s;
      a = l._def?.value ?? l.value;
    }
    if (typeof a != "string")
      throw new Error("Schema method literal must be a string");
    const c = a;
    if (c === "elicitation/create") {
      const l = async (d, m) => {
        const h = wn(a_, d);
        if (!h.success) {
          const f = h.error instanceof Error ? h.error.message : String(h.error);
          throw new Ee(Se.InvalidParams, `Invalid elicitation request: ${f}`);
        }
        const { params: y } = h.data;
        y.mode = y.mode ?? "form";
        const { supportsFormMode: g, supportsUrlMode: v } = Qx(this._capabilities.elicitation);
        if (y.mode === "form" && !g)
          throw new Ee(Se.InvalidParams, "Client does not support form-mode elicitation requests");
        if (y.mode === "url" && !v)
          throw new Ee(Se.InvalidParams, "Client does not support URL-mode elicitation requests");
        const C = await Promise.resolve(r(d, m));
        if (y.task) {
          const f = wn(Qi, C);
          if (!f.success) {
            const _ = f.error instanceof Error ? f.error.message : String(f.error);
            throw new Ee(Se.InvalidParams, `Invalid task creation result: ${_}`);
          }
          return f.data;
        }
        const P = wn(c_, C);
        if (!P.success) {
          const f = P.error instanceof Error ? P.error.message : String(P.error);
          throw new Ee(Se.InvalidParams, `Invalid elicitation result: ${f}`);
        }
        const S = P.data, w = y.mode === "form" ? y.requestedSchema : void 0;
        if (y.mode === "form" && S.action === "accept" && S.content && w && this._capabilities.elicitation?.form?.applyDefaults)
          try {
            Vs(w, S.content);
          } catch {
          }
        return S;
      };
      return super.setRequestHandler(t, l);
    }
    if (c === "sampling/createMessage") {
      const l = async (d, m) => {
        const h = wn(i_, d);
        if (!h.success) {
          const S = h.error instanceof Error ? h.error.message : String(h.error);
          throw new Ee(Se.InvalidParams, `Invalid sampling request: ${S}`);
        }
        const { params: y } = h.data, g = await Promise.resolve(r(d, m));
        if (y.task) {
          const S = wn(Qi, g);
          if (!S.success) {
            const w = S.error instanceof Error ? S.error.message : String(S.error);
            throw new Ee(Se.InvalidParams, `Invalid task creation result: ${w}`);
          }
          return S.data;
        }
        const C = y.tools || y.toolChoice ? s_ : o_, P = wn(C, g);
        if (!P.success) {
          const S = P.error instanceof Error ? P.error.message : String(P.error);
          throw new Ee(Se.InvalidParams, `Invalid sampling result: ${S}`);
        }
        return P.data;
      };
      return super.setRequestHandler(t, l);
    }
    return super.setRequestHandler(t, r);
  }
  assertCapability(t, r) {
    if (!this._serverCapabilities?.[t])
      throw new Error(`Server does not support ${t} (required for ${r})`);
  }
  async connect(t, r) {
    if (await super.connect(t), t.sessionId === void 0)
      try {
        const i = await this.request({
          method: "initialize",
          params: {
            protocolVersion: da,
            capabilities: this._capabilities,
            clientInfo: this._clientInfo
          }
        }, zg, r);
        if (i === void 0)
          throw new Error(`Server sent invalid initialize result: ${i}`);
        if (!r1.includes(i.protocolVersion))
          throw new Error(`Server's protocol version is not supported: ${i.protocolVersion}`);
        this._serverCapabilities = i.capabilities, this._serverVersion = i.serverInfo, t.setProtocolVersion && t.setProtocolVersion(i.protocolVersion), this._instructions = i.instructions, await this.notification({
          method: "notifications/initialized"
        }), this._pendingListChangedConfig && (this._setupListChangedHandlers(this._pendingListChangedConfig), this._pendingListChangedConfig = void 0);
      } catch (i) {
        throw this.close(), i;
      }
  }
  /**
   * After initialization has completed, this will be populated with the server's reported capabilities.
   */
  getServerCapabilities() {
    return this._serverCapabilities;
  }
  /**
   * After initialization has completed, this will be populated with information about the server's name and version.
   */
  getServerVersion() {
    return this._serverVersion;
  }
  /**
   * After initialization has completed, this may be populated with information about the server's instructions.
   */
  getInstructions() {
    return this._instructions;
  }
  assertCapabilityForMethod(t) {
    switch (t) {
      case "logging/setLevel":
        if (!this._serverCapabilities?.logging)
          throw new Error(`Server does not support logging (required for ${t})`);
        break;
      case "prompts/get":
      case "prompts/list":
        if (!this._serverCapabilities?.prompts)
          throw new Error(`Server does not support prompts (required for ${t})`);
        break;
      case "resources/list":
      case "resources/templates/list":
      case "resources/read":
      case "resources/subscribe":
      case "resources/unsubscribe":
        if (!this._serverCapabilities?.resources)
          throw new Error(`Server does not support resources (required for ${t})`);
        if (t === "resources/subscribe" && !this._serverCapabilities.resources.subscribe)
          throw new Error(`Server does not support resource subscriptions (required for ${t})`);
        break;
      case "tools/call":
      case "tools/list":
        if (!this._serverCapabilities?.tools)
          throw new Error(`Server does not support tools (required for ${t})`);
        break;
      case "completion/complete":
        if (!this._serverCapabilities?.completions)
          throw new Error(`Server does not support completions (required for ${t})`);
        break;
    }
  }
  assertNotificationCapability(t) {
    switch (t) {
      case "notifications/roots/list_changed":
        if (!this._capabilities.roots?.listChanged)
          throw new Error(`Client does not support roots list changed notifications (required for ${t})`);
        break;
    }
  }
  assertRequestHandlerCapability(t) {
    if (this._capabilities)
      switch (t) {
        case "sampling/createMessage":
          if (!this._capabilities.sampling)
            throw new Error(`Client does not support sampling capability (required for ${t})`);
          break;
        case "elicitation/create":
          if (!this._capabilities.elicitation)
            throw new Error(`Client does not support elicitation capability (required for ${t})`);
          break;
        case "roots/list":
          if (!this._capabilities.roots)
            throw new Error(`Client does not support roots capability (required for ${t})`);
          break;
        case "tasks/get":
        case "tasks/list":
        case "tasks/result":
        case "tasks/cancel":
          if (!this._capabilities.tasks)
            throw new Error(`Client does not support tasks capability (required for ${t})`);
          break;
      }
  }
  assertTaskCapability(t) {
    Jx(this._serverCapabilities?.tasks?.requests, t, "Server");
  }
  assertTaskHandlerCapability(t) {
    this._capabilities && Xx(this._capabilities.tasks?.requests, t, "Client");
  }
  async ping(t) {
    return this.request({ method: "ping" }, hi, t);
  }
  async complete(t, r) {
    return this.request({ method: "completion/complete", params: t }, u_, r);
  }
  async setLoggingLevel(t, r) {
    return this.request({ method: "logging/setLevel", params: { level: t } }, hi, r);
  }
  async getPrompt(t, r) {
    return this.request({ method: "prompts/get", params: t }, Xg, r);
  }
  async listPrompts(t, r) {
    return this.request({ method: "prompts/list", params: t }, Jg, r);
  }
  async listResources(t, r) {
    return this.request({ method: "resources/list", params: t }, Gg, r);
  }
  async listResourceTemplates(t, r) {
    return this.request({ method: "resources/templates/list", params: t }, Kg, r);
  }
  async readResource(t, r) {
    return this.request({ method: "resources/read", params: t }, Zg, r);
  }
  async subscribeResource(t, r) {
    return this.request({ method: "resources/subscribe", params: t }, hi, r);
  }
  async unsubscribeResource(t, r) {
    return this.request({ method: "resources/unsubscribe", params: t }, hi, r);
  }
  /**
   * Calls a tool and waits for the result. Automatically validates structured output if the tool has an outputSchema.
   *
   * For task-based execution with streaming behavior, use client.experimental.tasks.callToolStream() instead.
   */
  async callTool(t, r = pa, i) {
    if (this.isToolTaskRequired(t.name))
      throw new Ee(Se.InvalidRequest, `Tool "${t.name}" requires task-based execution. Use client.experimental.tasks.callToolStream() instead.`);
    const s = await this.request({ method: "tools/call", params: t }, r, i), a = this.getToolOutputValidator(t.name);
    if (a) {
      if (!s.structuredContent && !s.isError)
        throw new Ee(Se.InvalidRequest, `Tool ${t.name} has an output schema but did not return structured content`);
      if (s.structuredContent)
        try {
          const c = a(s.structuredContent);
          if (!c.valid)
            throw new Ee(Se.InvalidParams, `Structured content does not match the tool's output schema: ${c.errorMessage}`);
        } catch (c) {
          throw c instanceof Ee ? c : new Ee(Se.InvalidParams, `Failed to validate structured content: ${c instanceof Error ? c.message : String(c)}`);
        }
    }
    return s;
  }
  isToolTask(t) {
    return this._serverCapabilities?.tasks?.requests?.tools?.call ? this._cachedKnownTaskTools.has(t) : !1;
  }
  /**
   * Check if a tool requires task-based execution.
   * Unlike isToolTask which includes 'optional' tools, this only checks for 'required'.
   */
  isToolTaskRequired(t) {
    return this._cachedRequiredTaskTools.has(t);
  }
  /**
   * Cache validators for tool output schemas.
   * Called after listTools() to pre-compile validators for better performance.
   */
  cacheToolMetadata(t) {
    this._cachedToolOutputValidators.clear(), this._cachedKnownTaskTools.clear(), this._cachedRequiredTaskTools.clear();
    for (const r of t) {
      if (r.outputSchema) {
        const s = this._jsonSchemaValidator.getValidator(r.outputSchema);
        this._cachedToolOutputValidators.set(r.name, s);
      }
      const i = r.execution?.taskSupport;
      (i === "required" || i === "optional") && this._cachedKnownTaskTools.add(r.name), i === "required" && this._cachedRequiredTaskTools.add(r.name);
    }
  }
  /**
   * Get cached validator for a tool
   */
  getToolOutputValidator(t) {
    return this._cachedToolOutputValidators.get(t);
  }
  async listTools(t, r) {
    const i = await this.request({ method: "tools/list", params: t }, t_, r);
    return this.cacheToolMetadata(i.tools), i;
  }
  /**
   * Set up a single list changed handler.
   * @internal
   */
  _setupListChangedHandler(t, r, i, s) {
    const a = Y1.safeParse(i);
    if (!a.success)
      throw new Error(`Invalid ${t} listChanged options: ${a.error.message}`);
    if (typeof i.onChanged != "function")
      throw new Error(`Invalid ${t} listChanged options: onChanged must be a function`);
    const { autoRefresh: c, debounceMs: l } = a.data, { onChanged: d } = i, m = async () => {
      if (!c) {
        d(null, null);
        return;
      }
      try {
        const y = await s();
        d(null, y);
      } catch (y) {
        const g = y instanceof Error ? y : new Error(String(y));
        d(g, null);
      }
    }, h = () => {
      if (l) {
        const y = this._listChangedDebounceTimers.get(t);
        y && clearTimeout(y);
        const g = setTimeout(m, l);
        this._listChangedDebounceTimers.set(t, g);
      } else
        m();
    };
    this.setNotificationHandler(r, h);
  }
  async sendRootsListChanged() {
    return this.notification({ method: "notifications/roots/list_changed" });
  }
}
function xu(e) {
  return e ? e instanceof Headers ? Object.fromEntries(e.entries()) : Array.isArray(e) ? Object.fromEntries(e) : { ...e } : {};
}
function tN(e = fetch, t) {
  return t ? async (r, i) => {
    const s = {
      ...t,
      ...i,
      // Headers need special handling - merge instead of replace
      headers: i?.headers ? { ...xu(t.headers), ...xu(i.headers) } : t.headers
    };
    return e(r, s);
  } : e;
}
let Tl;
Tl = globalThis.crypto;
async function rN(e) {
  return (await Tl).getRandomValues(new Uint8Array(e));
}
async function nN(e) {
  const t = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-._~", r = Math.pow(2, 8) - Math.pow(2, 8) % t.length;
  let i = "";
  for (; i.length < e; ) {
    const s = await rN(e - i.length);
    for (const a of s)
      a < r && (i += t[a % t.length]);
  }
  return i;
}
async function iN(e) {
  return await nN(e);
}
async function oN(e) {
  const t = await (await Tl).subtle.digest("SHA-256", new TextEncoder().encode(e));
  return btoa(String.fromCharCode(...new Uint8Array(t))).replace(/\//g, "_").replace(/\+/g, "-").replace(/=/g, "");
}
async function sN(e) {
  if (e || (e = 43), e < 43 || e > 128)
    throw `Expected a length between 43 and 128. Received ${e}.`;
  const t = await iN(e), r = await oN(t);
  return {
    code_verifier: t,
    code_challenge: r
  };
}
const Mt = aR().superRefine((e, t) => {
  if (!URL.canParse(e))
    return t.addIssue({
      code: e1.custom,
      message: "URL must be parseable",
      fatal: !0
    }), lP;
}).refine((e) => {
  const t = new URL(e);
  return t.protocol !== "javascript:" && t.protocol !== "data:" && t.protocol !== "vbscript:";
}, { message: "URL cannot use javascript:, data:, or vbscript: scheme" }), aN = Lt({
  resource: $().url(),
  authorization_servers: oe(Mt).optional(),
  jwks_uri: $().url().optional(),
  scopes_supported: oe($()).optional(),
  bearer_methods_supported: oe($()).optional(),
  resource_signing_alg_values_supported: oe($()).optional(),
  resource_name: $().optional(),
  resource_documentation: $().optional(),
  resource_policy_uri: $().url().optional(),
  resource_tos_uri: $().url().optional(),
  tls_client_certificate_bound_access_tokens: it().optional(),
  authorization_details_types_supported: oe($()).optional(),
  dpop_signing_alg_values_supported: oe($()).optional(),
  dpop_bound_access_tokens_required: it().optional()
}), v_ = Lt({
  issuer: $(),
  authorization_endpoint: Mt,
  token_endpoint: Mt,
  registration_endpoint: Mt.optional(),
  scopes_supported: oe($()).optional(),
  response_types_supported: oe($()),
  response_modes_supported: oe($()).optional(),
  grant_types_supported: oe($()).optional(),
  token_endpoint_auth_methods_supported: oe($()).optional(),
  token_endpoint_auth_signing_alg_values_supported: oe($()).optional(),
  service_documentation: Mt.optional(),
  revocation_endpoint: Mt.optional(),
  revocation_endpoint_auth_methods_supported: oe($()).optional(),
  revocation_endpoint_auth_signing_alg_values_supported: oe($()).optional(),
  introspection_endpoint: $().optional(),
  introspection_endpoint_auth_methods_supported: oe($()).optional(),
  introspection_endpoint_auth_signing_alg_values_supported: oe($()).optional(),
  code_challenge_methods_supported: oe($()).optional(),
  client_id_metadata_document_supported: it().optional()
}), cN = Lt({
  issuer: $(),
  authorization_endpoint: Mt,
  token_endpoint: Mt,
  userinfo_endpoint: Mt.optional(),
  jwks_uri: Mt,
  registration_endpoint: Mt.optional(),
  scopes_supported: oe($()).optional(),
  response_types_supported: oe($()),
  response_modes_supported: oe($()).optional(),
  grant_types_supported: oe($()).optional(),
  acr_values_supported: oe($()).optional(),
  subject_types_supported: oe($()),
  id_token_signing_alg_values_supported: oe($()),
  id_token_encryption_alg_values_supported: oe($()).optional(),
  id_token_encryption_enc_values_supported: oe($()).optional(),
  userinfo_signing_alg_values_supported: oe($()).optional(),
  userinfo_encryption_alg_values_supported: oe($()).optional(),
  userinfo_encryption_enc_values_supported: oe($()).optional(),
  request_object_signing_alg_values_supported: oe($()).optional(),
  request_object_encryption_alg_values_supported: oe($()).optional(),
  request_object_encryption_enc_values_supported: oe($()).optional(),
  token_endpoint_auth_methods_supported: oe($()).optional(),
  token_endpoint_auth_signing_alg_values_supported: oe($()).optional(),
  display_values_supported: oe($()).optional(),
  claim_types_supported: oe($()).optional(),
  claims_supported: oe($()).optional(),
  service_documentation: $().optional(),
  claims_locales_supported: oe($()).optional(),
  ui_locales_supported: oe($()).optional(),
  claims_parameter_supported: it().optional(),
  request_parameter_supported: it().optional(),
  request_uri_parameter_supported: it().optional(),
  require_request_uri_registration: it().optional(),
  op_policy_uri: Mt.optional(),
  op_tos_uri: Mt.optional(),
  client_id_metadata_document_supported: it().optional()
}), uN = ce({
  ...cN.shape,
  ...v_.pick({
    code_challenge_methods_supported: !0
  }).shape
}), lN = ce({
  access_token: $(),
  id_token: $().optional(),
  // Optional for OAuth 2.1, but necessary in OpenID Connect
  token_type: $(),
  expires_in: t1().optional(),
  scope: $().optional(),
  refresh_token: $().optional()
}).strip(), dN = ce({
  error: $(),
  error_description: $().optional(),
  error_uri: $().optional()
}), Jp = Mt.optional().or(ge("").transform(() => {
})), fN = ce({
  redirect_uris: oe(Mt),
  token_endpoint_auth_method: $().optional(),
  grant_types: oe($()).optional(),
  response_types: oe($()).optional(),
  client_name: $().optional(),
  client_uri: Mt.optional(),
  logo_uri: Jp,
  scope: $().optional(),
  contacts: oe($()).optional(),
  tos_uri: Jp,
  policy_uri: $().optional(),
  jwks_uri: Mt.optional(),
  jwks: AR().optional(),
  software_id: $().optional(),
  software_version: $().optional(),
  software_statement: $().optional()
}).strip(), hN = ce({
  client_id: $(),
  client_secret: $().optional(),
  client_id_issued_at: Ue().optional(),
  client_secret_expires_at: Ue().optional()
}).strip(), pN = fN.merge(hN);
ce({
  error: $(),
  error_description: $().optional()
}).strip();
ce({
  token: $(),
  token_type_hint: $().optional()
}).strip();
function mN(e) {
  const t = typeof e == "string" ? new URL(e) : new URL(e.href);
  return t.hash = "", t;
}
function gN({ requestedResource: e, configuredResource: t }) {
  const r = typeof e == "string" ? new URL(e) : new URL(e.href), i = typeof t == "string" ? new URL(t) : new URL(t.href);
  if (r.origin !== i.origin || r.pathname.length < i.pathname.length)
    return !1;
  const s = r.pathname.endsWith("/") ? r.pathname : r.pathname + "/", a = i.pathname.endsWith("/") ? i.pathname : i.pathname + "/";
  return s.startsWith(a);
}
class Ot extends Error {
  constructor(t, r) {
    super(t), this.errorUri = r, this.name = this.constructor.name;
  }
  /**
   * Converts the error to a standard OAuth error response object
   */
  toResponseObject() {
    const t = {
      error: this.errorCode,
      error_description: this.message
    };
    return this.errorUri && (t.error_uri = this.errorUri), t;
  }
  get errorCode() {
    return this.constructor.errorCode;
  }
}
class Nu extends Ot {
}
Nu.errorCode = "invalid_request";
class ta extends Ot {
}
ta.errorCode = "invalid_client";
class ra extends Ot {
}
ra.errorCode = "invalid_grant";
class na extends Ot {
}
na.errorCode = "unauthorized_client";
class ku extends Ot {
}
ku.errorCode = "unsupported_grant_type";
class $u extends Ot {
}
$u.errorCode = "invalid_scope";
class Mu extends Ot {
}
Mu.errorCode = "access_denied";
class vi extends Ot {
}
vi.errorCode = "server_error";
class Lu extends Ot {
}
Lu.errorCode = "temporarily_unavailable";
class Fu extends Ot {
}
Fu.errorCode = "unsupported_response_type";
class Uu extends Ot {
}
Uu.errorCode = "unsupported_token_type";
class qu extends Ot {
}
qu.errorCode = "invalid_token";
class zu extends Ot {
}
zu.errorCode = "method_not_allowed";
class ju extends Ot {
}
ju.errorCode = "too_many_requests";
class ia extends Ot {
}
ia.errorCode = "invalid_client_metadata";
class Wu extends Ot {
}
Wu.errorCode = "insufficient_scope";
class Bu extends Ot {
}
Bu.errorCode = "invalid_target";
const _N = {
  [Nu.errorCode]: Nu,
  [ta.errorCode]: ta,
  [ra.errorCode]: ra,
  [na.errorCode]: na,
  [ku.errorCode]: ku,
  [$u.errorCode]: $u,
  [Mu.errorCode]: Mu,
  [vi.errorCode]: vi,
  [Lu.errorCode]: Lu,
  [Fu.errorCode]: Fu,
  [Uu.errorCode]: Uu,
  [qu.errorCode]: qu,
  [zu.errorCode]: zu,
  [ju.errorCode]: ju,
  [ia.errorCode]: ia,
  [Wu.errorCode]: Wu,
  [Bu.errorCode]: Bu
};
class ci extends Error {
  constructor(t) {
    super(t ?? "Unauthorized");
  }
}
function vN(e) {
  return ["client_secret_basic", "client_secret_post", "none"].includes(e);
}
const iu = "code", ou = "S256";
function yN(e, t) {
  const r = e.client_secret !== void 0;
  return "token_endpoint_auth_method" in e && e.token_endpoint_auth_method && vN(e.token_endpoint_auth_method) && (t.length === 0 || t.includes(e.token_endpoint_auth_method)) ? e.token_endpoint_auth_method : t.length === 0 ? r ? "client_secret_basic" : "none" : r && t.includes("client_secret_basic") ? "client_secret_basic" : r && t.includes("client_secret_post") ? "client_secret_post" : t.includes("none") ? "none" : r ? "client_secret_post" : "none";
}
function wN(e, t, r, i) {
  const { client_id: s, client_secret: a } = t;
  switch (e) {
    case "client_secret_basic":
      EN(s, a, r);
      return;
    case "client_secret_post":
      IN(s, a, i);
      return;
    case "none":
      bN(s, i);
      return;
    default:
      throw new Error(`Unsupported client authentication method: ${e}`);
  }
}
function EN(e, t, r) {
  if (!t)
    throw new Error("client_secret_basic authentication requires a client_secret");
  const i = btoa(`${e}:${t}`);
  r.set("Authorization", `Basic ${i}`);
}
function IN(e, t, r) {
  r.set("client_id", e), t && r.set("client_secret", t);
}
function bN(e, t) {
  t.set("client_id", e);
}
async function y_(e) {
  const t = e instanceof Response ? e.status : void 0, r = e instanceof Response ? await e.text() : e;
  try {
    const i = dN.parse(JSON.parse(r)), { error: s, error_description: a, error_uri: c } = i, l = _N[s] || vi;
    return new l(a || "", c);
  } catch (i) {
    const s = `${t ? `HTTP ${t}: ` : ""}Invalid OAuth error response: ${i}. Raw body: ${r}`;
    return new vi(s);
  }
}
async function js(e, t) {
  try {
    return await su(e, t);
  } catch (r) {
    if (r instanceof ta || r instanceof na)
      return await e.invalidateCredentials?.("all"), await su(e, t);
    if (r instanceof ra)
      return await e.invalidateCredentials?.("tokens"), await su(e, t);
    throw r;
  }
}
async function su(e, { serverUrl: t, authorizationCode: r, scope: i, resourceMetadataUrl: s, fetchFn: a }) {
  const c = await e.discoveryState?.();
  let l, d, m, h = s;
  if (!h && c?.resourceMetadataUrl && (h = new URL(c.resourceMetadataUrl)), c?.authorizationServerUrl) {
    if (d = c.authorizationServerUrl, l = c.resourceMetadata, m = c.authorizationServerMetadata ?? await E_(d, { fetchFn: a }), !l)
      try {
        l = await w_(t, { resourceMetadataUrl: h }, a);
      } catch {
      }
    (m !== c.authorizationServerMetadata || l !== c.resourceMetadata) && await e.saveDiscoveryState?.({
      authorizationServerUrl: String(d),
      resourceMetadataUrl: h?.toString(),
      resourceMetadata: l,
      authorizationServerMetadata: m
    });
  } else {
    const _ = await RN(t, { resourceMetadataUrl: h, fetchFn: a });
    d = _.authorizationServerUrl, m = _.authorizationServerMetadata, l = _.resourceMetadata, await e.saveDiscoveryState?.({
      authorizationServerUrl: String(d),
      resourceMetadataUrl: h?.toString(),
      resourceMetadata: l,
      authorizationServerMetadata: m
    });
  }
  const y = await CN(t, e, l), g = i || l?.scopes_supported?.join(" ") || e.clientMetadata.scope;
  let v = await Promise.resolve(e.clientInformation());
  if (!v) {
    if (r !== void 0)
      throw new Error("Existing OAuth client information is required when exchanging an authorization code");
    const _ = m?.client_id_metadata_document_supported === !0, b = e.clientMetadataUrl;
    if (b && !SN(b))
      throw new ia(`clientMetadataUrl must be a valid HTTPS URL with a non-root pathname, got: ${b}`);
    if (_ && b)
      v = {
        client_id: b
      }, await e.saveClientInformation?.(v);
    else {
      if (!e.saveClientInformation)
        throw new Error("OAuth client information must be saveable for dynamic registration");
      const A = await $N(d, {
        metadata: m,
        clientMetadata: e.clientMetadata,
        scope: g,
        fetchFn: a
      });
      await e.saveClientInformation(A), v = A;
    }
  }
  const C = !e.redirectUrl;
  if (r !== void 0 || C) {
    const _ = await kN(e, d, {
      metadata: m,
      resource: y,
      authorizationCode: r,
      fetchFn: a
    });
    return await e.saveTokens(_), "AUTHORIZED";
  }
  const P = await e.tokens();
  if (P?.refresh_token)
    try {
      const _ = await NN(d, {
        metadata: m,
        clientInformation: v,
        refreshToken: P.refresh_token,
        resource: y,
        addClientAuthentication: e.addClientAuthentication,
        fetchFn: a
      });
      return await e.saveTokens(_), "AUTHORIZED";
    } catch (_) {
      if (!(!(_ instanceof Ot) || _ instanceof vi)) throw _;
    }
  const S = e.state ? await e.state() : void 0, { authorizationUrl: w, codeVerifier: f } = await DN(d, {
    metadata: m,
    clientInformation: v,
    state: S,
    redirectUrl: e.redirectUrl,
    scope: g,
    resource: y
  });
  return await e.saveCodeVerifier(f), await e.redirectToAuthorization(w), "REDIRECT";
}
function SN(e) {
  if (!e)
    return !1;
  try {
    const t = new URL(e);
    return t.protocol === "https:" && t.pathname !== "/";
  } catch {
    return !1;
  }
}
async function CN(e, t, r) {
  const i = mN(e);
  if (t.validateResourceURL)
    return await t.validateResourceURL(i, r?.resource);
  if (r) {
    if (!gN({ requestedResource: i, configuredResource: r.resource }))
      throw new Error(`Protected resource ${r.resource} does not match expected ${i} (or origin)`);
    return new URL(r.resource);
  }
}
function Xp(e) {
  const t = e.headers.get("WWW-Authenticate");
  if (!t)
    return {};
  const [r, i] = t.split(" ");
  if (r.toLowerCase() !== "bearer" || !i)
    return {};
  const s = au(e, "resource_metadata") || void 0;
  let a;
  if (s)
    try {
      a = new URL(s);
    } catch {
    }
  const c = au(e, "scope") || void 0, l = au(e, "error") || void 0;
  return {
    resourceMetadataUrl: a,
    scope: c,
    error: l
  };
}
function au(e, t) {
  const r = e.headers.get("WWW-Authenticate");
  if (!r)
    return null;
  const i = new RegExp(`${t}=(?:"([^"]+)"|([^\\s,]+))`), s = r.match(i);
  return s ? s[1] || s[2] : null;
}
async function w_(e, t, r = fetch) {
  const i = await AN(e, "oauth-protected-resource", r, {
    protocolVersion: t?.protocolVersion,
    metadataUrl: t?.resourceMetadataUrl
  });
  if (!i || i.status === 404)
    throw await i?.body?.cancel(), new Error("Resource server does not implement OAuth 2.0 Protected Resource Metadata.");
  if (!i.ok)
    throw await i.body?.cancel(), new Error(`HTTP ${i.status} trying to load well-known OAuth protected resource metadata.`);
  return aN.parse(await i.json());
}
async function Al(e, t, r = fetch) {
  try {
    return await r(e, { headers: t });
  } catch (i) {
    if (i instanceof TypeError)
      return t ? Al(e, void 0, r) : void 0;
    throw i;
  }
}
function PN(e, t = "", r = {}) {
  return t.endsWith("/") && (t = t.slice(0, -1)), r.prependPathname ? `${t}/.well-known/${e}` : `/.well-known/${e}${t}`;
}
async function Qp(e, t, r = fetch) {
  return await Al(e, {
    "MCP-Protocol-Version": t
  }, r);
}
function TN(e, t) {
  return !e || e.status >= 400 && e.status < 500 && t !== "/";
}
async function AN(e, t, r, i) {
  const s = new URL(e), a = i?.protocolVersion ?? da;
  let c;
  if (i?.metadataUrl)
    c = new URL(i.metadataUrl);
  else {
    const d = PN(t, s.pathname);
    c = new URL(d, i?.metadataServerUrl ?? s), c.search = s.search;
  }
  let l = await Qp(c, a, r);
  if (!i?.metadataUrl && TN(l, s.pathname)) {
    const d = new URL(`/.well-known/${t}`, s);
    l = await Qp(d, a, r);
  }
  return l;
}
function ON(e) {
  const t = typeof e == "string" ? new URL(e) : e, r = t.pathname !== "/", i = [];
  if (!r)
    return i.push({
      url: new URL("/.well-known/oauth-authorization-server", t.origin),
      type: "oauth"
    }), i.push({
      url: new URL("/.well-known/openid-configuration", t.origin),
      type: "oidc"
    }), i;
  let s = t.pathname;
  return s.endsWith("/") && (s = s.slice(0, -1)), i.push({
    url: new URL(`/.well-known/oauth-authorization-server${s}`, t.origin),
    type: "oauth"
  }), i.push({
    url: new URL(`/.well-known/openid-configuration${s}`, t.origin),
    type: "oidc"
  }), i.push({
    url: new URL(`${s}/.well-known/openid-configuration`, t.origin),
    type: "oidc"
  }), i;
}
async function E_(e, { fetchFn: t = fetch, protocolVersion: r = da } = {}) {
  const i = {
    "MCP-Protocol-Version": r,
    Accept: "application/json"
  }, s = ON(e);
  for (const { url: a, type: c } of s) {
    const l = await Al(a, i, t);
    if (l) {
      if (!l.ok) {
        if (await l.body?.cancel(), l.status >= 400 && l.status < 500)
          continue;
        throw new Error(`HTTP ${l.status} trying to load ${c === "oauth" ? "OAuth" : "OpenID provider"} metadata from ${a}`);
      }
      return c === "oauth" ? v_.parse(await l.json()) : uN.parse(await l.json());
    }
  }
}
async function RN(e, t) {
  let r, i;
  try {
    r = await w_(e, { resourceMetadataUrl: t?.resourceMetadataUrl }, t?.fetchFn), r.authorization_servers && r.authorization_servers.length > 0 && (i = r.authorization_servers[0]);
  } catch {
  }
  i || (i = String(new URL("/", e)));
  const s = await E_(i, { fetchFn: t?.fetchFn });
  return {
    authorizationServerUrl: i,
    authorizationServerMetadata: s,
    resourceMetadata: r
  };
}
async function DN(e, { metadata: t, clientInformation: r, redirectUrl: i, scope: s, state: a, resource: c }) {
  let l;
  if (t) {
    if (l = new URL(t.authorization_endpoint), !t.response_types_supported.includes(iu))
      throw new Error(`Incompatible auth server: does not support response type ${iu}`);
    if (t.code_challenge_methods_supported && !t.code_challenge_methods_supported.includes(ou))
      throw new Error(`Incompatible auth server: does not support code challenge method ${ou}`);
  } else
    l = new URL("/authorize", e);
  const d = await sN(), m = d.code_verifier, h = d.code_challenge;
  return l.searchParams.set("response_type", iu), l.searchParams.set("client_id", r.client_id), l.searchParams.set("code_challenge", h), l.searchParams.set("code_challenge_method", ou), l.searchParams.set("redirect_uri", String(i)), a && l.searchParams.set("state", a), s && l.searchParams.set("scope", s), s?.includes("offline_access") && l.searchParams.append("prompt", "consent"), c && l.searchParams.set("resource", c.href), { authorizationUrl: l, codeVerifier: m };
}
function xN(e, t, r) {
  return new URLSearchParams({
    grant_type: "authorization_code",
    code: e,
    code_verifier: t,
    redirect_uri: String(r)
  });
}
async function I_(e, { metadata: t, tokenRequestParams: r, clientInformation: i, addClientAuthentication: s, resource: a, fetchFn: c }) {
  const l = t?.token_endpoint ? new URL(t.token_endpoint) : new URL("/token", e), d = new Headers({
    "Content-Type": "application/x-www-form-urlencoded",
    Accept: "application/json"
  });
  if (a && r.set("resource", a.href), s)
    await s(d, r, l, t);
  else if (i) {
    const h = t?.token_endpoint_auth_methods_supported ?? [], y = yN(i, h);
    wN(y, i, d, r);
  }
  const m = await (c ?? fetch)(l, {
    method: "POST",
    headers: d,
    body: r
  });
  if (!m.ok)
    throw await y_(m);
  return lN.parse(await m.json());
}
async function NN(e, { metadata: t, clientInformation: r, refreshToken: i, resource: s, addClientAuthentication: a, fetchFn: c }) {
  const l = new URLSearchParams({
    grant_type: "refresh_token",
    refresh_token: i
  }), d = await I_(e, {
    metadata: t,
    tokenRequestParams: l,
    clientInformation: r,
    addClientAuthentication: a,
    resource: s,
    fetchFn: c
  });
  return { refresh_token: i, ...d };
}
async function kN(e, t, { metadata: r, resource: i, authorizationCode: s, fetchFn: a } = {}) {
  const c = e.clientMetadata.scope;
  let l;
  if (e.prepareTokenRequest && (l = await e.prepareTokenRequest(c)), !l) {
    if (!s)
      throw new Error("Either provider.prepareTokenRequest() or authorizationCode is required");
    if (!e.redirectUrl)
      throw new Error("redirectUrl is required for authorization_code flow");
    const m = await e.codeVerifier();
    l = xN(s, m, e.redirectUrl);
  }
  const d = await e.clientInformation();
  return I_(t, {
    metadata: r,
    tokenRequestParams: l,
    clientInformation: d ?? void 0,
    addClientAuthentication: e.addClientAuthentication,
    resource: i,
    fetchFn: a
  });
}
async function $N(e, { metadata: t, clientMetadata: r, scope: i, fetchFn: s }) {
  let a;
  if (t) {
    if (!t.registration_endpoint)
      throw new Error("Incompatible auth server: does not support dynamic client registration");
    a = new URL(t.registration_endpoint);
  } else
    a = new URL("/register", e);
  const c = await (s ?? fetch)(a, {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify({
      ...r,
      ...i !== void 0 ? { scope: i } : {}
    })
  });
  if (!c.ok)
    throw await y_(c);
  return pN.parse(await c.json());
}
class em extends Error {
  constructor(t, r) {
    super(t), this.name = "ParseError", this.type = r.type, this.field = r.field, this.value = r.value, this.line = r.line;
  }
}
function cu(e) {
}
function MN(e) {
  if (typeof e == "function")
    throw new TypeError(
      "`callbacks` must be an object, got a function instead. Did you mean `{onEvent: fn}`?"
    );
  const { onEvent: t = cu, onError: r = cu, onRetry: i = cu, onComment: s } = e;
  let a = "", c = !0, l, d = "", m = "";
  function h(P) {
    const S = c ? P.replace(/^\xEF\xBB\xBF/, "") : P, [w, f] = LN(`${a}${S}`);
    for (const _ of w)
      y(_);
    a = f, c = !1;
  }
  function y(P) {
    if (P === "") {
      v();
      return;
    }
    if (P.startsWith(":")) {
      s && s(P.slice(P.startsWith(": ") ? 2 : 1));
      return;
    }
    const S = P.indexOf(":");
    if (S !== -1) {
      const w = P.slice(0, S), f = P[S + 1] === " " ? 2 : 1, _ = P.slice(S + f);
      g(w, _, P);
      return;
    }
    g(P, "", P);
  }
  function g(P, S, w) {
    switch (P) {
      case "event":
        m = S;
        break;
      case "data":
        d = `${d}${S}
`;
        break;
      case "id":
        l = S.includes("\0") ? void 0 : S;
        break;
      case "retry":
        /^\d+$/.test(S) ? i(parseInt(S, 10)) : r(
          new em(`Invalid \`retry\` value: "${S}"`, {
            type: "invalid-retry",
            value: S,
            line: w
          })
        );
        break;
      default:
        r(
          new em(
            `Unknown field "${P.length > 20 ? `${P.slice(0, 20)}…` : P}"`,
            { type: "unknown-field", field: P, value: S, line: w }
          )
        );
        break;
    }
  }
  function v() {
    d.length > 0 && t({
      id: l,
      event: m || void 0,
      // If the data buffer's last character is a U+000A LINE FEED (LF) character,
      // then remove the last character from the data buffer.
      data: d.endsWith(`
`) ? d.slice(0, -1) : d
    }), l = void 0, d = "", m = "";
  }
  function C(P = {}) {
    a && P.consume && y(a), c = !0, l = void 0, d = "", m = "", a = "";
  }
  return { feed: h, reset: C };
}
function LN(e) {
  const t = [];
  let r = "", i = 0;
  for (; i < e.length; ) {
    const s = e.indexOf("\r", i), a = e.indexOf(`
`, i);
    let c = -1;
    if (s !== -1 && a !== -1 ? c = Math.min(s, a) : s !== -1 ? s === e.length - 1 ? c = -1 : c = s : a !== -1 && (c = a), c === -1) {
      r = e.slice(i);
      break;
    } else {
      const l = e.slice(i, c);
      t.push(l), i = c + 1, e[i - 1] === "\r" && e[i] === `
` && i++;
    }
  }
  return [t, r];
}
class FN extends TransformStream {
  constructor({ onError: t, onRetry: r, onComment: i } = {}) {
    let s;
    super({
      start(a) {
        s = MN({
          onEvent: (c) => {
            a.enqueue(c);
          },
          onError(c) {
            t === "terminate" ? a.error(c) : typeof t == "function" && t(c);
          },
          onRetry: r,
          onComment: i
        });
      },
      transform(a) {
        s.feed(a);
      }
    });
  }
}
const UN = {
  initialReconnectionDelay: 1e3,
  maxReconnectionDelay: 3e4,
  reconnectionDelayGrowFactor: 1.5,
  maxRetries: 2
};
class ui extends Error {
  constructor(t, r) {
    super(`Streamable HTTP error: ${r}`), this.code = t;
  }
}
class qN {
  constructor(t, r) {
    this._hasCompletedAuthFlow = !1, this._url = t, this._resourceMetadataUrl = void 0, this._scope = void 0, this._requestInit = r?.requestInit, this._authProvider = r?.authProvider, this._fetch = r?.fetch, this._fetchWithInit = tN(r?.fetch, r?.requestInit), this._sessionId = r?.sessionId, this._reconnectionOptions = r?.reconnectionOptions ?? UN;
  }
  async _authThenStart() {
    if (!this._authProvider)
      throw new ci("No auth provider");
    let t;
    try {
      t = await js(this._authProvider, {
        serverUrl: this._url,
        resourceMetadataUrl: this._resourceMetadataUrl,
        scope: this._scope,
        fetchFn: this._fetchWithInit
      });
    } catch (r) {
      throw this.onerror?.(r), r;
    }
    if (t !== "AUTHORIZED")
      throw new ci();
    return await this._startOrAuthSse({ resumptionToken: void 0 });
  }
  async _commonHeaders() {
    const t = {};
    if (this._authProvider) {
      const i = await this._authProvider.tokens();
      i && (t.Authorization = `Bearer ${i.access_token}`);
    }
    this._sessionId && (t["mcp-session-id"] = this._sessionId), this._protocolVersion && (t["mcp-protocol-version"] = this._protocolVersion);
    const r = xu(this._requestInit?.headers);
    return new Headers({
      ...t,
      ...r
    });
  }
  async _startOrAuthSse(t) {
    const { resumptionToken: r } = t;
    try {
      const i = await this._commonHeaders();
      i.set("Accept", "text/event-stream"), r && i.set("last-event-id", r);
      const s = await (this._fetch ?? fetch)(this._url, {
        method: "GET",
        headers: i,
        signal: this._abortController?.signal
      });
      if (!s.ok) {
        if (await s.body?.cancel(), s.status === 401 && this._authProvider)
          return await this._authThenStart();
        if (s.status === 405)
          return;
        throw new ui(s.status, `Failed to open SSE stream: ${s.statusText}`);
      }
      this._handleSseStream(s.body, t, !0);
    } catch (i) {
      throw this.onerror?.(i), i;
    }
  }
  /**
   * Calculates the next reconnection delay using  backoff algorithm
   *
   * @param attempt Current reconnection attempt count for the specific stream
   * @returns Time to wait in milliseconds before next reconnection attempt
   */
  _getNextReconnectionDelay(t) {
    if (this._serverRetryMs !== void 0)
      return this._serverRetryMs;
    const r = this._reconnectionOptions.initialReconnectionDelay, i = this._reconnectionOptions.reconnectionDelayGrowFactor, s = this._reconnectionOptions.maxReconnectionDelay;
    return Math.min(r * Math.pow(i, t), s);
  }
  /**
   * Schedule a reconnection attempt using server-provided retry interval or backoff
   *
   * @param lastEventId The ID of the last received event for resumability
   * @param attemptCount Current reconnection attempt count for this specific stream
   */
  _scheduleReconnection(t, r = 0) {
    const i = this._reconnectionOptions.maxRetries;
    if (r >= i) {
      this.onerror?.(new Error(`Maximum reconnection attempts (${i}) exceeded.`));
      return;
    }
    const s = this._getNextReconnectionDelay(r);
    this._reconnectionTimeout = setTimeout(() => {
      this._startOrAuthSse(t).catch((a) => {
        this.onerror?.(new Error(`Failed to reconnect SSE stream: ${a instanceof Error ? a.message : String(a)}`)), this._scheduleReconnection(t, r + 1);
      });
    }, s);
  }
  _handleSseStream(t, r, i) {
    if (!t)
      return;
    const { onresumptiontoken: s, replayMessageId: a } = r;
    let c, l = !1, d = !1;
    (async () => {
      try {
        const h = t.pipeThrough(new TextDecoderStream()).pipeThrough(new FN({
          onRetry: (v) => {
            this._serverRetryMs = v;
          }
        })).getReader();
        for (; ; ) {
          const { value: v, done: C } = await h.read();
          if (C)
            break;
          if (v.id && (c = v.id, l = !0, s?.(v.id)), !!v.data && (!v.event || v.event === "message"))
            try {
              const P = Hc.parse(JSON.parse(v.data));
              Ki(P) && (d = !0, a !== void 0 && (P.id = a)), this.onmessage?.(P);
            } catch (P) {
              this.onerror?.(P);
            }
        }
        (i || l) && !d && this._abortController && !this._abortController.signal.aborted && this._scheduleReconnection({
          resumptionToken: c,
          onresumptiontoken: s,
          replayMessageId: a
        }, 0);
      } catch (h) {
        if (this.onerror?.(new Error(`SSE stream disconnected: ${h}`)), (i || l) && !d && this._abortController && !this._abortController.signal.aborted)
          try {
            this._scheduleReconnection({
              resumptionToken: c,
              onresumptiontoken: s,
              replayMessageId: a
            }, 0);
          } catch (v) {
            this.onerror?.(new Error(`Failed to reconnect: ${v instanceof Error ? v.message : String(v)}`));
          }
      }
    })();
  }
  async start() {
    if (this._abortController)
      throw new Error("StreamableHTTPClientTransport already started! If using Client class, note that connect() calls start() automatically.");
    this._abortController = new AbortController();
  }
  /**
   * Call this method after the user has finished authorizing via their user agent and is redirected back to the MCP client application. This will exchange the authorization code for an access token, enabling the next connection attempt to successfully auth.
   */
  async finishAuth(t) {
    if (!this._authProvider)
      throw new ci("No auth provider");
    if (await js(this._authProvider, {
      serverUrl: this._url,
      authorizationCode: t,
      resourceMetadataUrl: this._resourceMetadataUrl,
      scope: this._scope,
      fetchFn: this._fetchWithInit
    }) !== "AUTHORIZED")
      throw new ci("Failed to authorize");
  }
  async close() {
    this._reconnectionTimeout && (clearTimeout(this._reconnectionTimeout), this._reconnectionTimeout = void 0), this._abortController?.abort(), this.onclose?.();
  }
  async send(t, r) {
    try {
      const { resumptionToken: i, onresumptiontoken: s } = r || {};
      if (i) {
        this._startOrAuthSse({ resumptionToken: i, replayMessageId: Du(t) ? t.id : void 0 }).catch((g) => this.onerror?.(g));
        return;
      }
      const a = await this._commonHeaders();
      a.set("content-type", "application/json"), a.set("accept", "application/json, text/event-stream");
      const c = {
        ...this._requestInit,
        method: "POST",
        headers: a,
        body: JSON.stringify(t),
        signal: this._abortController?.signal
      }, l = await (this._fetch ?? fetch)(this._url, c), d = l.headers.get("mcp-session-id");
      if (d && (this._sessionId = d), !l.ok) {
        const g = await l.text().catch(() => null);
        if (l.status === 401 && this._authProvider) {
          if (this._hasCompletedAuthFlow)
            throw new ui(401, "Server returned 401 after successful authentication");
          const { resourceMetadataUrl: v, scope: C } = Xp(l);
          if (this._resourceMetadataUrl = v, this._scope = C, await js(this._authProvider, {
            serverUrl: this._url,
            resourceMetadataUrl: this._resourceMetadataUrl,
            scope: this._scope,
            fetchFn: this._fetchWithInit
          }) !== "AUTHORIZED")
            throw new ci();
          return this._hasCompletedAuthFlow = !0, this.send(t);
        }
        if (l.status === 403 && this._authProvider) {
          const { resourceMetadataUrl: v, scope: C, error: P } = Xp(l);
          if (P === "insufficient_scope") {
            const S = l.headers.get("WWW-Authenticate");
            if (this._lastUpscopingHeader === S)
              throw new ui(403, "Server returned 403 after trying upscoping");
            if (C && (this._scope = C), v && (this._resourceMetadataUrl = v), this._lastUpscopingHeader = S ?? void 0, await js(this._authProvider, {
              serverUrl: this._url,
              resourceMetadataUrl: this._resourceMetadataUrl,
              scope: this._scope,
              fetchFn: this._fetch
            }) !== "AUTHORIZED")
              throw new ci();
            return this.send(t);
          }
        }
        throw new ui(l.status, `Error POSTing to endpoint: ${g}`);
      }
      if (this._hasCompletedAuthFlow = !1, this._lastUpscopingHeader = void 0, l.status === 202) {
        await l.body?.cancel(), v1(t) && this._startOrAuthSse({ resumptionToken: void 0 }).catch((g) => this.onerror?.(g));
        return;
      }
      const h = (Array.isArray(t) ? t : [t]).filter((g) => "method" in g && "id" in g && g.id !== void 0).length > 0, y = l.headers.get("content-type");
      if (h)
        if (y?.includes("text/event-stream"))
          this._handleSseStream(l.body, { onresumptiontoken: s }, !1);
        else if (y?.includes("application/json")) {
          const g = await l.json(), v = Array.isArray(g) ? g.map((C) => Hc.parse(C)) : [Hc.parse(g)];
          for (const C of v)
            this.onmessage?.(C);
        } else
          throw await l.body?.cancel(), new ui(-1, `Unexpected content type: ${y}`);
      else
        await l.body?.cancel();
    } catch (i) {
      throw this.onerror?.(i), i;
    }
  }
  get sessionId() {
    return this._sessionId;
  }
  /**
   * Terminates the current session by sending a DELETE request to the server.
   *
   * Clients that no longer need a particular session
   * (e.g., because the user is leaving the client application) SHOULD send an
   * HTTP DELETE to the MCP endpoint with the Mcp-Session-Id header to explicitly
   * terminate the session.
   *
   * The server MAY respond with HTTP 405 Method Not Allowed, indicating that
   * the server does not allow clients to terminate sessions.
   */
  async terminateSession() {
    if (this._sessionId)
      try {
        const t = await this._commonHeaders(), r = {
          ...this._requestInit,
          method: "DELETE",
          headers: t,
          signal: this._abortController?.signal
        }, i = await (this._fetch ?? fetch)(this._url, r);
        if (await i.body?.cancel(), !i.ok && i.status !== 405)
          throw new ui(i.status, `Failed to terminate session: ${i.statusText}`);
        this._sessionId = void 0;
      } catch (t) {
        throw this.onerror?.(t), t;
      }
  }
  setProtocolVersion(t) {
    this._protocolVersion = t;
  }
  get protocolVersion() {
    return this._protocolVersion;
  }
  /**
   * Resume an SSE stream from a previous event ID.
   * Opens a GET SSE connection with Last-Event-ID header to replay missed events.
   *
   * @param lastEventId The event ID to resume from
   * @param options Optional callback to receive new resumption tokens
   */
  async resumeStream(t, r) {
    await this._startOrAuthSse({
      resumptionToken: t,
      onresumptiontoken: r?.onresumptiontoken
    });
  }
}
var Zi = { exports: {} };
/**
 * @license
 * Lodash <https://lodash.com/>
 * Copyright OpenJS Foundation and other contributors <https://openjsf.org/>
 * Released under MIT license <https://lodash.com/license>
 * Based on Underscore.js 1.8.3 <http://underscorejs.org/LICENSE>
 * Copyright Jeremy Ashkenas, DocumentCloud and Investigative Reporters & Editors
 */
var zN = Zi.exports, tm;
function jN() {
  return tm || (tm = 1, (function(e, t) {
    (function() {
      var r, i = "4.18.1", s = 200, a = "Unsupported core-js use. Try https://npms.io/search?q=ponyfill.", c = "Expected a function", l = "Invalid `variable` option passed into `_.template`", d = "Invalid `imports` option passed into `_.template`", m = "__lodash_hash_undefined__", h = 500, y = "__lodash_placeholder__", g = 1, v = 2, C = 4, P = 1, S = 2, w = 1, f = 2, _ = 4, b = 8, E = 16, A = 32, R = 64, U = 128, Y = 256, Q = 512, K = 30, re = "...", ie = 800, se = 16, _e = 1, qe = 2, Ge = 3, Pe = 1 / 0, ct = 9007199254740991, te = 17976931348623157e292, q = NaN, G = 4294967295, z = G - 1, D = G >>> 1, N = [
        ["ary", U],
        ["bind", w],
        ["bindKey", f],
        ["curry", b],
        ["curryRight", E],
        ["flip", Q],
        ["partial", A],
        ["partialRight", R],
        ["rearg", Y]
      ], B = "[object Arguments]", de = "[object Array]", me = "[object AsyncFunction]", Ne = "[object Boolean]", Ae = "[object Date]", F = "[object DOMException]", j = "[object Error]", X = "[object Function]", ne = "[object GeneratorFunction]", ue = "[object Map]", be = "[object Number]", It = "[object Null]", vt = "[object Object]", Rt = "[object Promise]", jt = "[object Proxy]", ft = "[object RegExp]", Pt = "[object Set]", Tt = "[object String]", sn = "[object Symbol]", Ei = "[object Undefined]", Pr = "[object WeakMap]", Ii = "[object WeakSet]", an = "[object ArrayBuffer]", zr = "[object DataView]", bi = "[object Float32Array]", Ia = "[object Float64Array]", ba = "[object Int8Array]", Sa = "[object Int16Array]", Ca = "[object Int32Array]", Pa = "[object Uint8Array]", Ta = "[object Uint8ClampedArray]", Aa = "[object Uint16Array]", Oa = "[object Uint32Array]", oy = /\b__p \+= '';/g, sy = /\b(__p \+=) '' \+/g, ay = /(__e\(.*?\)|\b__t\)) \+\n'';/g, $l = /&(?:amp|lt|gt|quot|#39);/g, Ml = /[&<>"']/g, cy = RegExp($l.source), uy = RegExp(Ml.source), ly = /<%-([\s\S]+?)%>/g, dy = /<%([\s\S]+?)%>/g, Ll = /<%=([\s\S]+?)%>/g, fy = /\.|\[(?:[^[\]]*|(["'])(?:(?!\1)[^\\]|\\.)*?\1)\]/, hy = /^\w*$/, py = /[^.[\]]+|\[(?:(-?\d+(?:\.\d+)?)|(["'])((?:(?!\2)[^\\]|\\.)*?)\2)\]|(?=(?:\.|\[\])(?:\.|\[\]|$))/g, Ra = /[\\^$.*+?()[\]{}|]/g, my = RegExp(Ra.source), Da = /^\s+/, gy = /\s/, _y = /\{(?:\n\/\* \[wrapped with .+\] \*\/)?\n?/, vy = /\{\n\/\* \[wrapped with (.+)\] \*/, yy = /,? & /, wy = /[^\x00-\x2f\x3a-\x40\x5b-\x60\x7b-\x7f]+/g, Fl = /[()=,{}\[\]\/\s]/, Ey = /\\(\\)?/g, Iy = /\$\{([^\\}]*(?:\\.[^\\}]*)*)\}/g, Ul = /\w*$/, by = /^[-+]0x[0-9a-f]+$/i, Sy = /^0b[01]+$/i, Cy = /^\[object .+?Constructor\]$/, Py = /^0o[0-7]+$/i, Ty = /^(?:0|[1-9]\d*)$/, Ay = /[\xc0-\xd6\xd8-\xf6\xf8-\xff\u0100-\u017f]/g, fo = /($^)/, Oy = /['\n\r\u2028\u2029\\]/g, ho = "\\ud800-\\udfff", Ry = "\\u0300-\\u036f", Dy = "\\ufe20-\\ufe2f", xy = "\\u20d0-\\u20ff", ql = Ry + Dy + xy, zl = "\\u2700-\\u27bf", jl = "a-z\\xdf-\\xf6\\xf8-\\xff", Ny = "\\xac\\xb1\\xd7\\xf7", ky = "\\x00-\\x2f\\x3a-\\x40\\x5b-\\x60\\x7b-\\xbf", $y = "\\u2000-\\u206f", My = " \\t\\x0b\\f\\xa0\\ufeff\\n\\r\\u2028\\u2029\\u1680\\u180e\\u2000\\u2001\\u2002\\u2003\\u2004\\u2005\\u2006\\u2007\\u2008\\u2009\\u200a\\u202f\\u205f\\u3000", Wl = "A-Z\\xc0-\\xd6\\xd8-\\xde", Bl = "\\ufe0e\\ufe0f", Hl = Ny + ky + $y + My, xa = "['’]", Ly = "[" + ho + "]", Vl = "[" + Hl + "]", po = "[" + ql + "]", Gl = "\\d+", Fy = "[" + zl + "]", Kl = "[" + jl + "]", Zl = "[^" + ho + Hl + Gl + zl + jl + Wl + "]", Na = "\\ud83c[\\udffb-\\udfff]", Uy = "(?:" + po + "|" + Na + ")", Yl = "[^" + ho + "]", ka = "(?:\\ud83c[\\udde6-\\uddff]){2}", $a = "[\\ud800-\\udbff][\\udc00-\\udfff]", Vn = "[" + Wl + "]", Jl = "\\u200d", Xl = "(?:" + Kl + "|" + Zl + ")", qy = "(?:" + Vn + "|" + Zl + ")", Ql = "(?:" + xa + "(?:d|ll|m|re|s|t|ve))?", ed = "(?:" + xa + "(?:D|LL|M|RE|S|T|VE))?", td = Uy + "?", rd = "[" + Bl + "]?", zy = "(?:" + Jl + "(?:" + [Yl, ka, $a].join("|") + ")" + rd + td + ")*", jy = "\\d*(?:1st|2nd|3rd|(?![123])\\dth)(?=\\b|[A-Z_])", Wy = "\\d*(?:1ST|2ND|3RD|(?![123])\\dTH)(?=\\b|[a-z_])", nd = rd + td + zy, By = "(?:" + [Fy, ka, $a].join("|") + ")" + nd, Hy = "(?:" + [Yl + po + "?", po, ka, $a, Ly].join("|") + ")", Vy = RegExp(xa, "g"), Gy = RegExp(po, "g"), Ma = RegExp(Na + "(?=" + Na + ")|" + Hy + nd, "g"), Ky = RegExp([
        Vn + "?" + Kl + "+" + Ql + "(?=" + [Vl, Vn, "$"].join("|") + ")",
        qy + "+" + ed + "(?=" + [Vl, Vn + Xl, "$"].join("|") + ")",
        Vn + "?" + Xl + "+" + Ql,
        Vn + "+" + ed,
        Wy,
        jy,
        Gl,
        By
      ].join("|"), "g"), Zy = RegExp("[" + Jl + ho + ql + Bl + "]"), Yy = /[a-z][A-Z]|[A-Z]{2}[a-z]|[0-9][a-zA-Z]|[a-zA-Z][0-9]|[^a-zA-Z0-9 ]/, Jy = [
        "Array",
        "Buffer",
        "DataView",
        "Date",
        "Error",
        "Float32Array",
        "Float64Array",
        "Function",
        "Int8Array",
        "Int16Array",
        "Int32Array",
        "Map",
        "Math",
        "Object",
        "Promise",
        "RegExp",
        "Set",
        "String",
        "Symbol",
        "TypeError",
        "Uint8Array",
        "Uint8ClampedArray",
        "Uint16Array",
        "Uint32Array",
        "WeakMap",
        "_",
        "clearTimeout",
        "isFinite",
        "parseInt",
        "setTimeout"
      ], Xy = -1, nt = {};
      nt[bi] = nt[Ia] = nt[ba] = nt[Sa] = nt[Ca] = nt[Pa] = nt[Ta] = nt[Aa] = nt[Oa] = !0, nt[B] = nt[de] = nt[an] = nt[Ne] = nt[zr] = nt[Ae] = nt[j] = nt[X] = nt[ue] = nt[be] = nt[vt] = nt[ft] = nt[Pt] = nt[Tt] = nt[Pr] = !1;
      var Ke = {};
      Ke[B] = Ke[de] = Ke[an] = Ke[zr] = Ke[Ne] = Ke[Ae] = Ke[bi] = Ke[Ia] = Ke[ba] = Ke[Sa] = Ke[Ca] = Ke[ue] = Ke[be] = Ke[vt] = Ke[ft] = Ke[Pt] = Ke[Tt] = Ke[sn] = Ke[Pa] = Ke[Ta] = Ke[Aa] = Ke[Oa] = !0, Ke[j] = Ke[X] = Ke[Pr] = !1;
      var Qy = {
        // Latin-1 Supplement block.
        À: "A",
        Á: "A",
        Â: "A",
        Ã: "A",
        Ä: "A",
        Å: "A",
        à: "a",
        á: "a",
        â: "a",
        ã: "a",
        ä: "a",
        å: "a",
        Ç: "C",
        ç: "c",
        Ð: "D",
        ð: "d",
        È: "E",
        É: "E",
        Ê: "E",
        Ë: "E",
        è: "e",
        é: "e",
        ê: "e",
        ë: "e",
        Ì: "I",
        Í: "I",
        Î: "I",
        Ï: "I",
        ì: "i",
        í: "i",
        î: "i",
        ï: "i",
        Ñ: "N",
        ñ: "n",
        Ò: "O",
        Ó: "O",
        Ô: "O",
        Õ: "O",
        Ö: "O",
        Ø: "O",
        ò: "o",
        ó: "o",
        ô: "o",
        õ: "o",
        ö: "o",
        ø: "o",
        Ù: "U",
        Ú: "U",
        Û: "U",
        Ü: "U",
        ù: "u",
        ú: "u",
        û: "u",
        ü: "u",
        Ý: "Y",
        ý: "y",
        ÿ: "y",
        Æ: "Ae",
        æ: "ae",
        Þ: "Th",
        þ: "th",
        ß: "ss",
        // Latin Extended-A block.
        Ā: "A",
        Ă: "A",
        Ą: "A",
        ā: "a",
        ă: "a",
        ą: "a",
        Ć: "C",
        Ĉ: "C",
        Ċ: "C",
        Č: "C",
        ć: "c",
        ĉ: "c",
        ċ: "c",
        č: "c",
        Ď: "D",
        Đ: "D",
        ď: "d",
        đ: "d",
        Ē: "E",
        Ĕ: "E",
        Ė: "E",
        Ę: "E",
        Ě: "E",
        ē: "e",
        ĕ: "e",
        ė: "e",
        ę: "e",
        ě: "e",
        Ĝ: "G",
        Ğ: "G",
        Ġ: "G",
        Ģ: "G",
        ĝ: "g",
        ğ: "g",
        ġ: "g",
        ģ: "g",
        Ĥ: "H",
        Ħ: "H",
        ĥ: "h",
        ħ: "h",
        Ĩ: "I",
        Ī: "I",
        Ĭ: "I",
        Į: "I",
        İ: "I",
        ĩ: "i",
        ī: "i",
        ĭ: "i",
        į: "i",
        ı: "i",
        Ĵ: "J",
        ĵ: "j",
        Ķ: "K",
        ķ: "k",
        ĸ: "k",
        Ĺ: "L",
        Ļ: "L",
        Ľ: "L",
        Ŀ: "L",
        Ł: "L",
        ĺ: "l",
        ļ: "l",
        ľ: "l",
        ŀ: "l",
        ł: "l",
        Ń: "N",
        Ņ: "N",
        Ň: "N",
        Ŋ: "N",
        ń: "n",
        ņ: "n",
        ň: "n",
        ŋ: "n",
        Ō: "O",
        Ŏ: "O",
        Ő: "O",
        ō: "o",
        ŏ: "o",
        ő: "o",
        Ŕ: "R",
        Ŗ: "R",
        Ř: "R",
        ŕ: "r",
        ŗ: "r",
        ř: "r",
        Ś: "S",
        Ŝ: "S",
        Ş: "S",
        Š: "S",
        ś: "s",
        ŝ: "s",
        ş: "s",
        š: "s",
        Ţ: "T",
        Ť: "T",
        Ŧ: "T",
        ţ: "t",
        ť: "t",
        ŧ: "t",
        Ũ: "U",
        Ū: "U",
        Ŭ: "U",
        Ů: "U",
        Ű: "U",
        Ų: "U",
        ũ: "u",
        ū: "u",
        ŭ: "u",
        ů: "u",
        ű: "u",
        ų: "u",
        Ŵ: "W",
        ŵ: "w",
        Ŷ: "Y",
        ŷ: "y",
        Ÿ: "Y",
        Ź: "Z",
        Ż: "Z",
        Ž: "Z",
        ź: "z",
        ż: "z",
        ž: "z",
        Ĳ: "IJ",
        ĳ: "ij",
        Œ: "Oe",
        œ: "oe",
        ŉ: "'n",
        ſ: "s"
      }, ew = {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
      }, tw = {
        "&amp;": "&",
        "&lt;": "<",
        "&gt;": ">",
        "&quot;": '"',
        "&#39;": "'"
      }, rw = {
        "\\": "\\",
        "'": "'",
        "\n": "n",
        "\r": "r",
        "\u2028": "u2028",
        "\u2029": "u2029"
      }, nw = parseFloat, iw = parseInt, id = typeof rs == "object" && rs && rs.Object === Object && rs, ow = typeof self == "object" && self && self.Object === Object && self, Dt = id || ow || Function("return this")(), La = t && !t.nodeType && t, Tn = La && !0 && e && !e.nodeType && e, od = Tn && Tn.exports === La, Fa = od && id.process, gr = (function() {
        try {
          var M = Tn && Tn.require && Tn.require("util").types;
          return M || Fa && Fa.binding && Fa.binding("util");
        } catch {
        }
      })(), sd = gr && gr.isArrayBuffer, ad = gr && gr.isDate, cd = gr && gr.isMap, ud = gr && gr.isRegExp, ld = gr && gr.isSet, dd = gr && gr.isTypedArray;
      function ir(M, V, W) {
        switch (W.length) {
          case 0:
            return M.call(V);
          case 1:
            return M.call(V, W[0]);
          case 2:
            return M.call(V, W[0], W[1]);
          case 3:
            return M.call(V, W[0], W[1], W[2]);
        }
        return M.apply(V, W);
      }
      function sw(M, V, W, le) {
        for (var Ie = -1, Fe = M == null ? 0 : M.length; ++Ie < Fe; ) {
          var bt = M[Ie];
          V(le, bt, W(bt), M);
        }
        return le;
      }
      function or(M, V) {
        for (var W = -1, le = M == null ? 0 : M.length; ++W < le && V(M[W], W, M) !== !1; )
          ;
        return M;
      }
      function aw(M, V) {
        for (var W = M == null ? 0 : M.length; W-- && V(M[W], W, M) !== !1; )
          ;
        return M;
      }
      function fd(M, V) {
        for (var W = -1, le = M == null ? 0 : M.length; ++W < le; )
          if (!V(M[W], W, M))
            return !1;
        return !0;
      }
      function cn(M, V) {
        for (var W = -1, le = M == null ? 0 : M.length, Ie = 0, Fe = []; ++W < le; ) {
          var bt = M[W];
          V(bt, W, M) && (Fe[Ie++] = bt);
        }
        return Fe;
      }
      function mo(M, V) {
        var W = M == null ? 0 : M.length;
        return !!W && Gn(M, V, 0) > -1;
      }
      function Ua(M, V, W) {
        for (var le = -1, Ie = M == null ? 0 : M.length; ++le < Ie; )
          if (W(V, M[le]))
            return !0;
        return !1;
      }
      function ut(M, V) {
        for (var W = -1, le = M == null ? 0 : M.length, Ie = Array(le); ++W < le; )
          Ie[W] = V(M[W], W, M);
        return Ie;
      }
      function un(M, V) {
        for (var W = -1, le = V.length, Ie = M.length; ++W < le; )
          M[Ie + W] = V[W];
        return M;
      }
      function qa(M, V, W, le) {
        var Ie = -1, Fe = M == null ? 0 : M.length;
        for (le && Fe && (W = M[++Ie]); ++Ie < Fe; )
          W = V(W, M[Ie], Ie, M);
        return W;
      }
      function cw(M, V, W, le) {
        var Ie = M == null ? 0 : M.length;
        for (le && Ie && (W = M[--Ie]); Ie--; )
          W = V(W, M[Ie], Ie, M);
        return W;
      }
      function za(M, V) {
        for (var W = -1, le = M == null ? 0 : M.length; ++W < le; )
          if (V(M[W], W, M))
            return !0;
        return !1;
      }
      var uw = ja("length");
      function lw(M) {
        return M.split("");
      }
      function dw(M) {
        return M.match(wy) || [];
      }
      function hd(M, V, W) {
        var le;
        return W(M, function(Ie, Fe, bt) {
          if (V(Ie, Fe, bt))
            return le = Fe, !1;
        }), le;
      }
      function go(M, V, W, le) {
        for (var Ie = M.length, Fe = W + (le ? 1 : -1); le ? Fe-- : ++Fe < Ie; )
          if (V(M[Fe], Fe, M))
            return Fe;
        return -1;
      }
      function Gn(M, V, W) {
        return V === V ? bw(M, V, W) : go(M, pd, W);
      }
      function fw(M, V, W, le) {
        for (var Ie = W - 1, Fe = M.length; ++Ie < Fe; )
          if (le(M[Ie], V))
            return Ie;
        return -1;
      }
      function pd(M) {
        return M !== M;
      }
      function md(M, V) {
        var W = M == null ? 0 : M.length;
        return W ? Ba(M, V) / W : q;
      }
      function ja(M) {
        return function(V) {
          return V == null ? r : V[M];
        };
      }
      function Wa(M) {
        return function(V) {
          return M == null ? r : M[V];
        };
      }
      function gd(M, V, W, le, Ie) {
        return Ie(M, function(Fe, bt, He) {
          W = le ? (le = !1, Fe) : V(W, Fe, bt, He);
        }), W;
      }
      function hw(M, V) {
        var W = M.length;
        for (M.sort(V); W--; )
          M[W] = M[W].value;
        return M;
      }
      function Ba(M, V) {
        for (var W, le = -1, Ie = M.length; ++le < Ie; ) {
          var Fe = V(M[le]);
          Fe !== r && (W = W === r ? Fe : W + Fe);
        }
        return W;
      }
      function Ha(M, V) {
        for (var W = -1, le = Array(M); ++W < M; )
          le[W] = V(W);
        return le;
      }
      function pw(M, V) {
        return ut(V, function(W) {
          return [W, M[W]];
        });
      }
      function _d(M) {
        return M && M.slice(0, Ed(M) + 1).replace(Da, "");
      }
      function sr(M) {
        return function(V) {
          return M(V);
        };
      }
      function Va(M, V) {
        return ut(V, function(W) {
          return M[W];
        });
      }
      function Si(M, V) {
        return M.has(V);
      }
      function vd(M, V) {
        for (var W = -1, le = M.length; ++W < le && Gn(V, M[W], 0) > -1; )
          ;
        return W;
      }
      function yd(M, V) {
        for (var W = M.length; W-- && Gn(V, M[W], 0) > -1; )
          ;
        return W;
      }
      function mw(M, V) {
        for (var W = M.length, le = 0; W--; )
          M[W] === V && ++le;
        return le;
      }
      var gw = Wa(Qy), _w = Wa(ew);
      function vw(M) {
        return "\\" + rw[M];
      }
      function yw(M, V) {
        return M == null ? r : M[V];
      }
      function Kn(M) {
        return Zy.test(M);
      }
      function ww(M) {
        return Yy.test(M);
      }
      function Ew(M) {
        for (var V, W = []; !(V = M.next()).done; )
          W.push(V.value);
        return W;
      }
      function Ga(M) {
        var V = -1, W = Array(M.size);
        return M.forEach(function(le, Ie) {
          W[++V] = [Ie, le];
        }), W;
      }
      function wd(M, V) {
        return function(W) {
          return M(V(W));
        };
      }
      function ln(M, V) {
        for (var W = -1, le = M.length, Ie = 0, Fe = []; ++W < le; ) {
          var bt = M[W];
          (bt === V || bt === y) && (M[W] = y, Fe[Ie++] = W);
        }
        return Fe;
      }
      function _o(M) {
        var V = -1, W = Array(M.size);
        return M.forEach(function(le) {
          W[++V] = le;
        }), W;
      }
      function Iw(M) {
        var V = -1, W = Array(M.size);
        return M.forEach(function(le) {
          W[++V] = [le, le];
        }), W;
      }
      function bw(M, V, W) {
        for (var le = W - 1, Ie = M.length; ++le < Ie; )
          if (M[le] === V)
            return le;
        return -1;
      }
      function Sw(M, V, W) {
        for (var le = W + 1; le--; )
          if (M[le] === V)
            return le;
        return le;
      }
      function Zn(M) {
        return Kn(M) ? Pw(M) : uw(M);
      }
      function Tr(M) {
        return Kn(M) ? Tw(M) : lw(M);
      }
      function Ed(M) {
        for (var V = M.length; V-- && gy.test(M.charAt(V)); )
          ;
        return V;
      }
      var Cw = Wa(tw);
      function Pw(M) {
        for (var V = Ma.lastIndex = 0; Ma.test(M); )
          ++V;
        return V;
      }
      function Tw(M) {
        return M.match(Ma) || [];
      }
      function Aw(M) {
        return M.match(Ky) || [];
      }
      var Ow = (function M(V) {
        V = V == null ? Dt : Yn.defaults(Dt.Object(), V, Yn.pick(Dt, Jy));
        var W = V.Array, le = V.Date, Ie = V.Error, Fe = V.Function, bt = V.Math, He = V.Object, Ka = V.RegExp, Rw = V.String, _r = V.TypeError, vo = W.prototype, Dw = Fe.prototype, Jn = He.prototype, yo = V["__core-js_shared__"], wo = Dw.toString, ze = Jn.hasOwnProperty, xw = 0, Id = (function() {
          var n = /[^.]+$/.exec(yo && yo.keys && yo.keys.IE_PROTO || "");
          return n ? "Symbol(src)_1." + n : "";
        })(), Eo = Jn.toString, Nw = wo.call(He), kw = Dt._, $w = Ka(
          "^" + wo.call(ze).replace(Ra, "\\$&").replace(/hasOwnProperty|(function).*?(?=\\\()| for .+?(?=\\\])/g, "$1.*?") + "$"
        ), Io = od ? V.Buffer : r, dn = V.Symbol, bo = V.Uint8Array, bd = Io ? Io.allocUnsafe : r, So = wd(He.getPrototypeOf, He), Sd = He.create, Cd = Jn.propertyIsEnumerable, Co = vo.splice, Pd = dn ? dn.isConcatSpreadable : r, Ci = dn ? dn.iterator : r, An = dn ? dn.toStringTag : r, Po = (function() {
          try {
            var n = Nn(He, "defineProperty");
            return n({}, "", {}), n;
          } catch {
          }
        })(), Mw = V.clearTimeout !== Dt.clearTimeout && V.clearTimeout, Lw = le && le.now !== Dt.Date.now && le.now, Fw = V.setTimeout !== Dt.setTimeout && V.setTimeout, To = bt.ceil, Ao = bt.floor, Za = He.getOwnPropertySymbols, Uw = Io ? Io.isBuffer : r, Td = V.isFinite, qw = vo.join, zw = wd(He.keys, He), St = bt.max, Wt = bt.min, jw = le.now, Ww = V.parseInt, Ad = bt.random, Bw = vo.reverse, Ya = Nn(V, "DataView"), Pi = Nn(V, "Map"), Ja = Nn(V, "Promise"), Xn = Nn(V, "Set"), Ti = Nn(V, "WeakMap"), Ai = Nn(He, "create"), Oo = Ti && new Ti(), Qn = {}, Hw = kn(Ya), Vw = kn(Pi), Gw = kn(Ja), Kw = kn(Xn), Zw = kn(Ti), Ro = dn ? dn.prototype : r, Oi = Ro ? Ro.valueOf : r, Od = Ro ? Ro.toString : r;
        function T(n) {
          if (_t(n) && !Ce(n) && !(n instanceof $e)) {
            if (n instanceof vr)
              return n;
            if (ze.call(n, "__wrapped__"))
              return Df(n);
          }
          return new vr(n);
        }
        var ei = /* @__PURE__ */ (function() {
          function n() {
          }
          return function(o) {
            if (!ht(o))
              return {};
            if (Sd)
              return Sd(o);
            n.prototype = o;
            var u = new n();
            return n.prototype = r, u;
          };
        })();
        function Do() {
        }
        function vr(n, o) {
          this.__wrapped__ = n, this.__actions__ = [], this.__chain__ = !!o, this.__index__ = 0, this.__values__ = r;
        }
        T.templateSettings = {
          /**
           * Used to detect `data` property values to be HTML-escaped.
           *
           * @memberOf _.templateSettings
           * @type {RegExp}
           */
          escape: ly,
          /**
           * Used to detect code to be evaluated.
           *
           * @memberOf _.templateSettings
           * @type {RegExp}
           */
          evaluate: dy,
          /**
           * Used to detect `data` property values to inject.
           *
           * @memberOf _.templateSettings
           * @type {RegExp}
           */
          interpolate: Ll,
          /**
           * Used to reference the data object in the template text.
           *
           * @memberOf _.templateSettings
           * @type {string}
           */
          variable: "",
          /**
           * Used to import variables into the compiled template.
           *
           * @memberOf _.templateSettings
           * @type {Object}
           */
          imports: {
            /**
             * A reference to the `lodash` function.
             *
             * @memberOf _.templateSettings.imports
             * @type {Function}
             */
            _: T
          }
        }, T.prototype = Do.prototype, T.prototype.constructor = T, vr.prototype = ei(Do.prototype), vr.prototype.constructor = vr;
        function $e(n) {
          this.__wrapped__ = n, this.__actions__ = [], this.__dir__ = 1, this.__filtered__ = !1, this.__iteratees__ = [], this.__takeCount__ = G, this.__views__ = [];
        }
        function Yw() {
          var n = new $e(this.__wrapped__);
          return n.__actions__ = Xt(this.__actions__), n.__dir__ = this.__dir__, n.__filtered__ = this.__filtered__, n.__iteratees__ = Xt(this.__iteratees__), n.__takeCount__ = this.__takeCount__, n.__views__ = Xt(this.__views__), n;
        }
        function Jw() {
          if (this.__filtered__) {
            var n = new $e(this);
            n.__dir__ = -1, n.__filtered__ = !0;
          } else
            n = this.clone(), n.__dir__ *= -1;
          return n;
        }
        function Xw() {
          var n = this.__wrapped__.value(), o = this.__dir__, u = Ce(n), p = o < 0, I = u ? n.length : 0, O = lI(0, I, this.__views__), x = O.start, k = O.end, L = k - x, Z = p ? k : x - 1, J = this.__iteratees__, ee = J.length, ae = 0, pe = Wt(L, this.__takeCount__);
          if (!u || !p && I == L && pe == L)
            return Qd(n, this.__actions__);
          var we = [];
          e:
            for (; L-- && ae < pe; ) {
              Z += o;
              for (var Oe = -1, ve = n[Z]; ++Oe < ee; ) {
                var ke = J[Oe], Me = ke.iteratee, ur = ke.type, Kt = Me(ve);
                if (ur == qe)
                  ve = Kt;
                else if (!Kt) {
                  if (ur == _e)
                    continue e;
                  break e;
                }
              }
              we[ae++] = ve;
            }
          return we;
        }
        $e.prototype = ei(Do.prototype), $e.prototype.constructor = $e;
        function On(n) {
          var o = -1, u = n == null ? 0 : n.length;
          for (this.clear(); ++o < u; ) {
            var p = n[o];
            this.set(p[0], p[1]);
          }
        }
        function Qw() {
          this.__data__ = Ai ? Ai(null) : {}, this.size = 0;
        }
        function eE(n) {
          var o = this.has(n) && delete this.__data__[n];
          return this.size -= o ? 1 : 0, o;
        }
        function tE(n) {
          var o = this.__data__;
          if (Ai) {
            var u = o[n];
            return u === m ? r : u;
          }
          return ze.call(o, n) ? o[n] : r;
        }
        function rE(n) {
          var o = this.__data__;
          return Ai ? o[n] !== r : ze.call(o, n);
        }
        function nE(n, o) {
          var u = this.__data__;
          return this.size += this.has(n) ? 0 : 1, u[n] = Ai && o === r ? m : o, this;
        }
        On.prototype.clear = Qw, On.prototype.delete = eE, On.prototype.get = tE, On.prototype.has = rE, On.prototype.set = nE;
        function jr(n) {
          var o = -1, u = n == null ? 0 : n.length;
          for (this.clear(); ++o < u; ) {
            var p = n[o];
            this.set(p[0], p[1]);
          }
        }
        function iE() {
          this.__data__ = [], this.size = 0;
        }
        function oE(n) {
          var o = this.__data__, u = xo(o, n);
          if (u < 0)
            return !1;
          var p = o.length - 1;
          return u == p ? o.pop() : Co.call(o, u, 1), --this.size, !0;
        }
        function sE(n) {
          var o = this.__data__, u = xo(o, n);
          return u < 0 ? r : o[u][1];
        }
        function aE(n) {
          return xo(this.__data__, n) > -1;
        }
        function cE(n, o) {
          var u = this.__data__, p = xo(u, n);
          return p < 0 ? (++this.size, u.push([n, o])) : u[p][1] = o, this;
        }
        jr.prototype.clear = iE, jr.prototype.delete = oE, jr.prototype.get = sE, jr.prototype.has = aE, jr.prototype.set = cE;
        function Wr(n) {
          var o = -1, u = n == null ? 0 : n.length;
          for (this.clear(); ++o < u; ) {
            var p = n[o];
            this.set(p[0], p[1]);
          }
        }
        function uE() {
          this.size = 0, this.__data__ = {
            hash: new On(),
            map: new (Pi || jr)(),
            string: new On()
          };
        }
        function lE(n) {
          var o = Bo(this, n).delete(n);
          return this.size -= o ? 1 : 0, o;
        }
        function dE(n) {
          return Bo(this, n).get(n);
        }
        function fE(n) {
          return Bo(this, n).has(n);
        }
        function hE(n, o) {
          var u = Bo(this, n), p = u.size;
          return u.set(n, o), this.size += u.size == p ? 0 : 1, this;
        }
        Wr.prototype.clear = uE, Wr.prototype.delete = lE, Wr.prototype.get = dE, Wr.prototype.has = fE, Wr.prototype.set = hE;
        function Rn(n) {
          var o = -1, u = n == null ? 0 : n.length;
          for (this.__data__ = new Wr(); ++o < u; )
            this.add(n[o]);
        }
        function pE(n) {
          return this.__data__.set(n, m), this;
        }
        function mE(n) {
          return this.__data__.has(n);
        }
        Rn.prototype.add = Rn.prototype.push = pE, Rn.prototype.has = mE;
        function Ar(n) {
          var o = this.__data__ = new jr(n);
          this.size = o.size;
        }
        function gE() {
          this.__data__ = new jr(), this.size = 0;
        }
        function _E(n) {
          var o = this.__data__, u = o.delete(n);
          return this.size = o.size, u;
        }
        function vE(n) {
          return this.__data__.get(n);
        }
        function yE(n) {
          return this.__data__.has(n);
        }
        function wE(n, o) {
          var u = this.__data__;
          if (u instanceof jr) {
            var p = u.__data__;
            if (!Pi || p.length < s - 1)
              return p.push([n, o]), this.size = ++u.size, this;
            u = this.__data__ = new Wr(p);
          }
          return u.set(n, o), this.size = u.size, this;
        }
        Ar.prototype.clear = gE, Ar.prototype.delete = _E, Ar.prototype.get = vE, Ar.prototype.has = yE, Ar.prototype.set = wE;
        function Rd(n, o) {
          var u = Ce(n), p = !u && $n(n), I = !u && !p && gn(n), O = !u && !p && !I && ii(n), x = u || p || I || O, k = x ? Ha(n.length, Rw) : [], L = k.length;
          for (var Z in n)
            (o || ze.call(n, Z)) && !(x && // Safari 9 has enumerable `arguments.length` in strict mode.
            (Z == "length" || // Node.js 0.10 has enumerable non-index properties on buffers.
            I && (Z == "offset" || Z == "parent") || // PhantomJS 2 has enumerable non-index properties on typed arrays.
            O && (Z == "buffer" || Z == "byteLength" || Z == "byteOffset") || // Skip index properties.
            Vr(Z, L))) && k.push(Z);
          return k;
        }
        function Dd(n) {
          var o = n.length;
          return o ? n[cc(0, o - 1)] : r;
        }
        function EE(n, o) {
          return Ho(Xt(n), Dn(o, 0, n.length));
        }
        function IE(n) {
          return Ho(Xt(n));
        }
        function Xa(n, o, u) {
          (u !== r && !Rr(n[o], u) || u === r && !(o in n)) && Mr(n, o, u);
        }
        function Ri(n, o, u) {
          var p = n[o];
          (!(ze.call(n, o) && Rr(p, u)) || u === r && !(o in n)) && Mr(n, o, u);
        }
        function xo(n, o) {
          for (var u = n.length; u--; )
            if (Rr(n[u][0], o))
              return u;
          return -1;
        }
        function bE(n, o, u, p) {
          return fn(n, function(I, O, x) {
            o(p, I, u(I), x);
          }), p;
        }
        function xd(n, o) {
          return n && Fr(o, At(o), n);
        }
        function SE(n, o) {
          return n && Fr(o, er(o), n);
        }
        function Mr(n, o, u) {
          o == "__proto__" && Po ? Po(n, o, {
            configurable: !0,
            enumerable: !0,
            value: u,
            writable: !0
          }) : n[o] = u;
        }
        function Qa(n, o) {
          for (var u = -1, p = o.length, I = W(p), O = n == null; ++u < p; )
            I[u] = O ? r : kc(n, o[u]);
          return I;
        }
        function Dn(n, o, u) {
          return n === n && (u !== r && (n = n <= u ? n : u), o !== r && (n = n >= o ? n : o)), n;
        }
        function yr(n, o, u, p, I, O) {
          var x, k = o & g, L = o & v, Z = o & C;
          if (u && (x = I ? u(n, p, I, O) : u(n)), x !== r)
            return x;
          if (!ht(n))
            return n;
          var J = Ce(n);
          if (J) {
            if (x = fI(n), !k)
              return Xt(n, x);
          } else {
            var ee = Bt(n), ae = ee == X || ee == ne;
            if (gn(n))
              return rf(n, k);
            if (ee == vt || ee == B || ae && !I) {
              if (x = L || ae ? {} : If(n), !k)
                return L ? tI(n, SE(x, n)) : eI(n, xd(x, n));
            } else {
              if (!Ke[ee])
                return I ? n : {};
              x = hI(n, ee, k);
            }
          }
          O || (O = new Ar());
          var pe = O.get(n);
          if (pe)
            return pe;
          O.set(n, x), Jf(n) ? n.forEach(function(ve) {
            x.add(yr(ve, o, u, ve, n, O));
          }) : Zf(n) && n.forEach(function(ve, ke) {
            x.set(ke, yr(ve, o, u, ke, n, O));
          });
          var we = Z ? L ? yc : vc : L ? er : At, Oe = J ? r : we(n);
          return or(Oe || n, function(ve, ke) {
            Oe && (ke = ve, ve = n[ke]), Ri(x, ke, yr(ve, o, u, ke, n, O));
          }), x;
        }
        function CE(n) {
          var o = At(n);
          return function(u) {
            return Nd(u, n, o);
          };
        }
        function Nd(n, o, u) {
          var p = u.length;
          if (n == null)
            return !p;
          for (n = He(n); p--; ) {
            var I = u[p], O = o[I], x = n[I];
            if (x === r && !(I in n) || !O(x))
              return !1;
          }
          return !0;
        }
        function kd(n, o, u) {
          if (typeof n != "function")
            throw new _r(c);
          return Li(function() {
            n.apply(r, u);
          }, o);
        }
        function Di(n, o, u, p) {
          var I = -1, O = mo, x = !0, k = n.length, L = [], Z = o.length;
          if (!k)
            return L;
          u && (o = ut(o, sr(u))), p ? (O = Ua, x = !1) : o.length >= s && (O = Si, x = !1, o = new Rn(o));
          e:
            for (; ++I < k; ) {
              var J = n[I], ee = u == null ? J : u(J);
              if (J = p || J !== 0 ? J : 0, x && ee === ee) {
                for (var ae = Z; ae--; )
                  if (o[ae] === ee)
                    continue e;
                L.push(J);
              } else O(o, ee, p) || L.push(J);
            }
          return L;
        }
        var fn = cf(Lr), $d = cf(tc, !0);
        function PE(n, o) {
          var u = !0;
          return fn(n, function(p, I, O) {
            return u = !!o(p, I, O), u;
          }), u;
        }
        function No(n, o, u) {
          for (var p = -1, I = n.length; ++p < I; ) {
            var O = n[p], x = o(O);
            if (x != null && (k === r ? x === x && !cr(x) : u(x, k)))
              var k = x, L = O;
          }
          return L;
        }
        function TE(n, o, u, p) {
          var I = n.length;
          for (u = Te(u), u < 0 && (u = -u > I ? 0 : I + u), p = p === r || p > I ? I : Te(p), p < 0 && (p += I), p = u > p ? 0 : Qf(p); u < p; )
            n[u++] = o;
          return n;
        }
        function Md(n, o) {
          var u = [];
          return fn(n, function(p, I, O) {
            o(p, I, O) && u.push(p);
          }), u;
        }
        function xt(n, o, u, p, I) {
          var O = -1, x = n.length;
          for (u || (u = mI), I || (I = []); ++O < x; ) {
            var k = n[O];
            o > 0 && u(k) ? o > 1 ? xt(k, o - 1, u, p, I) : un(I, k) : p || (I[I.length] = k);
          }
          return I;
        }
        var ec = uf(), Ld = uf(!0);
        function Lr(n, o) {
          return n && ec(n, o, At);
        }
        function tc(n, o) {
          return n && Ld(n, o, At);
        }
        function ko(n, o) {
          return cn(o, function(u) {
            return Gr(n[u]);
          });
        }
        function xn(n, o) {
          o = pn(o, n);
          for (var u = 0, p = o.length; n != null && u < p; )
            n = n[Or(o[u++])];
          return u && u == p ? n : r;
        }
        function Fd(n, o, u) {
          var p = o(n);
          return Ce(n) ? p : un(p, u(n));
        }
        function Vt(n) {
          return n == null ? n === r ? Ei : It : An && An in He(n) ? uI(n) : II(n);
        }
        function rc(n, o) {
          return n > o;
        }
        function AE(n, o) {
          return n != null && ze.call(n, o);
        }
        function OE(n, o) {
          return n != null && o in He(n);
        }
        function RE(n, o, u) {
          return n >= Wt(o, u) && n < St(o, u);
        }
        function nc(n, o, u) {
          for (var p = u ? Ua : mo, I = n[0].length, O = n.length, x = O, k = W(O), L = 1 / 0, Z = []; x--; ) {
            var J = n[x];
            x && o && (J = ut(J, sr(o))), L = Wt(J.length, L), k[x] = !u && (o || I >= 120 && J.length >= 120) ? new Rn(x && J) : r;
          }
          J = n[0];
          var ee = -1, ae = k[0];
          e:
            for (; ++ee < I && Z.length < L; ) {
              var pe = J[ee], we = o ? o(pe) : pe;
              if (pe = u || pe !== 0 ? pe : 0, !(ae ? Si(ae, we) : p(Z, we, u))) {
                for (x = O; --x; ) {
                  var Oe = k[x];
                  if (!(Oe ? Si(Oe, we) : p(n[x], we, u)))
                    continue e;
                }
                ae && ae.push(we), Z.push(pe);
              }
            }
          return Z;
        }
        function DE(n, o, u, p) {
          return Lr(n, function(I, O, x) {
            o(p, u(I), O, x);
          }), p;
        }
        function xi(n, o, u) {
          o = pn(o, n), n = Pf(n, o);
          var p = n == null ? n : n[Or(Er(o))];
          return p == null ? r : ir(p, n, u);
        }
        function Ud(n) {
          return _t(n) && Vt(n) == B;
        }
        function xE(n) {
          return _t(n) && Vt(n) == an;
        }
        function NE(n) {
          return _t(n) && Vt(n) == Ae;
        }
        function Ni(n, o, u, p, I) {
          return n === o ? !0 : n == null || o == null || !_t(n) && !_t(o) ? n !== n && o !== o : kE(n, o, u, p, Ni, I);
        }
        function kE(n, o, u, p, I, O) {
          var x = Ce(n), k = Ce(o), L = x ? de : Bt(n), Z = k ? de : Bt(o);
          L = L == B ? vt : L, Z = Z == B ? vt : Z;
          var J = L == vt, ee = Z == vt, ae = L == Z;
          if (ae && gn(n)) {
            if (!gn(o))
              return !1;
            x = !0, J = !1;
          }
          if (ae && !J)
            return O || (O = new Ar()), x || ii(n) ? yf(n, o, u, p, I, O) : aI(n, o, L, u, p, I, O);
          if (!(u & P)) {
            var pe = J && ze.call(n, "__wrapped__"), we = ee && ze.call(o, "__wrapped__");
            if (pe || we) {
              var Oe = pe ? n.value() : n, ve = we ? o.value() : o;
              return O || (O = new Ar()), I(Oe, ve, u, p, O);
            }
          }
          return ae ? (O || (O = new Ar()), cI(n, o, u, p, I, O)) : !1;
        }
        function $E(n) {
          return _t(n) && Bt(n) == ue;
        }
        function ic(n, o, u, p) {
          var I = u.length, O = I, x = !p;
          if (n == null)
            return !O;
          for (n = He(n); I--; ) {
            var k = u[I];
            if (x && k[2] ? k[1] !== n[k[0]] : !(k[0] in n))
              return !1;
          }
          for (; ++I < O; ) {
            k = u[I];
            var L = k[0], Z = n[L], J = k[1];
            if (x && k[2]) {
              if (Z === r && !(L in n))
                return !1;
            } else {
              var ee = new Ar();
              if (p)
                var ae = p(Z, J, L, n, o, ee);
              if (!(ae === r ? Ni(J, Z, P | S, p, ee) : ae))
                return !1;
            }
          }
          return !0;
        }
        function qd(n) {
          if (!ht(n) || _I(n))
            return !1;
          var o = Gr(n) ? $w : Cy;
          return o.test(kn(n));
        }
        function ME(n) {
          return _t(n) && Vt(n) == ft;
        }
        function LE(n) {
          return _t(n) && Bt(n) == Pt;
        }
        function FE(n) {
          return _t(n) && Jo(n.length) && !!nt[Vt(n)];
        }
        function zd(n) {
          return typeof n == "function" ? n : n == null ? tr : typeof n == "object" ? Ce(n) ? Bd(n[0], n[1]) : Wd(n) : dh(n);
        }
        function oc(n) {
          if (!Mi(n))
            return zw(n);
          var o = [];
          for (var u in He(n))
            ze.call(n, u) && u != "constructor" && o.push(u);
          return o;
        }
        function UE(n) {
          if (!ht(n))
            return EI(n);
          var o = Mi(n), u = [];
          for (var p in n)
            p == "constructor" && (o || !ze.call(n, p)) || u.push(p);
          return u;
        }
        function sc(n, o) {
          return n < o;
        }
        function jd(n, o) {
          var u = -1, p = Qt(n) ? W(n.length) : [];
          return fn(n, function(I, O, x) {
            p[++u] = o(I, O, x);
          }), p;
        }
        function Wd(n) {
          var o = Ec(n);
          return o.length == 1 && o[0][2] ? Sf(o[0][0], o[0][1]) : function(u) {
            return u === n || ic(u, n, o);
          };
        }
        function Bd(n, o) {
          return bc(n) && bf(o) ? Sf(Or(n), o) : function(u) {
            var p = kc(u, n);
            return p === r && p === o ? $c(u, n) : Ni(o, p, P | S);
          };
        }
        function $o(n, o, u, p, I) {
          n !== o && ec(o, function(O, x) {
            if (I || (I = new Ar()), ht(O))
              qE(n, o, x, u, $o, p, I);
            else {
              var k = p ? p(Cc(n, x), O, x + "", n, o, I) : r;
              k === r && (k = O), Xa(n, x, k);
            }
          }, er);
        }
        function qE(n, o, u, p, I, O, x) {
          var k = Cc(n, u), L = Cc(o, u), Z = x.get(L);
          if (Z) {
            Xa(n, u, Z);
            return;
          }
          var J = O ? O(k, L, u + "", n, o, x) : r, ee = J === r;
          if (ee) {
            var ae = Ce(L), pe = !ae && gn(L), we = !ae && !pe && ii(L);
            J = L, ae || pe || we ? Ce(k) ? J = k : yt(k) ? J = Xt(k) : pe ? (ee = !1, J = rf(L, !0)) : we ? (ee = !1, J = nf(L, !0)) : J = [] : Fi(L) || $n(L) ? (J = k, $n(k) ? J = eh(k) : (!ht(k) || Gr(k)) && (J = If(L))) : ee = !1;
          }
          ee && (x.set(L, J), I(J, L, p, O, x), x.delete(L)), Xa(n, u, J);
        }
        function Hd(n, o) {
          var u = n.length;
          if (u)
            return o += o < 0 ? u : 0, Vr(o, u) ? n[o] : r;
        }
        function Vd(n, o, u) {
          o.length ? o = ut(o, function(O) {
            return Ce(O) ? function(x) {
              return xn(x, O.length === 1 ? O[0] : O);
            } : O;
          }) : o = [tr];
          var p = -1;
          o = ut(o, sr(ye()));
          var I = jd(n, function(O, x, k) {
            var L = ut(o, function(Z) {
              return Z(O);
            });
            return { criteria: L, index: ++p, value: O };
          });
          return hw(I, function(O, x) {
            return QE(O, x, u);
          });
        }
        function zE(n, o) {
          return Gd(n, o, function(u, p) {
            return $c(n, p);
          });
        }
        function Gd(n, o, u) {
          for (var p = -1, I = o.length, O = {}; ++p < I; ) {
            var x = o[p], k = xn(n, x);
            u(k, x) && ki(O, pn(x, n), k);
          }
          return O;
        }
        function jE(n) {
          return function(o) {
            return xn(o, n);
          };
        }
        function ac(n, o, u, p) {
          var I = p ? fw : Gn, O = -1, x = o.length, k = n;
          for (n === o && (o = Xt(o)), u && (k = ut(n, sr(u))); ++O < x; )
            for (var L = 0, Z = o[O], J = u ? u(Z) : Z; (L = I(k, J, L, p)) > -1; )
              k !== n && Co.call(k, L, 1), Co.call(n, L, 1);
          return n;
        }
        function Kd(n, o) {
          for (var u = n ? o.length : 0, p = u - 1; u--; ) {
            var I = o[u];
            if (u == p || I !== O) {
              var O = I;
              Vr(I) ? Co.call(n, I, 1) : dc(n, I);
            }
          }
          return n;
        }
        function cc(n, o) {
          return n + Ao(Ad() * (o - n + 1));
        }
        function WE(n, o, u, p) {
          for (var I = -1, O = St(To((o - n) / (u || 1)), 0), x = W(O); O--; )
            x[p ? O : ++I] = n, n += u;
          return x;
        }
        function uc(n, o) {
          var u = "";
          if (!n || o < 1 || o > ct)
            return u;
          do
            o % 2 && (u += n), o = Ao(o / 2), o && (n += n);
          while (o);
          return u;
        }
        function Re(n, o) {
          return Pc(Cf(n, o, tr), n + "");
        }
        function BE(n) {
          return Dd(oi(n));
        }
        function HE(n, o) {
          var u = oi(n);
          return Ho(u, Dn(o, 0, u.length));
        }
        function ki(n, o, u, p) {
          if (!ht(n))
            return n;
          o = pn(o, n);
          for (var I = -1, O = o.length, x = O - 1, k = n; k != null && ++I < O; ) {
            var L = Or(o[I]), Z = u;
            if (L === "__proto__" || L === "constructor" || L === "prototype")
              return n;
            if (I != x) {
              var J = k[L];
              Z = p ? p(J, L, k) : r, Z === r && (Z = ht(J) ? J : Vr(o[I + 1]) ? [] : {});
            }
            Ri(k, L, Z), k = k[L];
          }
          return n;
        }
        var Zd = Oo ? function(n, o) {
          return Oo.set(n, o), n;
        } : tr, VE = Po ? function(n, o) {
          return Po(n, "toString", {
            configurable: !0,
            enumerable: !1,
            value: Lc(o),
            writable: !0
          });
        } : tr;
        function GE(n) {
          return Ho(oi(n));
        }
        function wr(n, o, u) {
          var p = -1, I = n.length;
          o < 0 && (o = -o > I ? 0 : I + o), u = u > I ? I : u, u < 0 && (u += I), I = o > u ? 0 : u - o >>> 0, o >>>= 0;
          for (var O = W(I); ++p < I; )
            O[p] = n[p + o];
          return O;
        }
        function KE(n, o) {
          var u;
          return fn(n, function(p, I, O) {
            return u = o(p, I, O), !u;
          }), !!u;
        }
        function Mo(n, o, u) {
          var p = 0, I = n == null ? p : n.length;
          if (typeof o == "number" && o === o && I <= D) {
            for (; p < I; ) {
              var O = p + I >>> 1, x = n[O];
              x !== null && !cr(x) && (u ? x <= o : x < o) ? p = O + 1 : I = O;
            }
            return I;
          }
          return lc(n, o, tr, u);
        }
        function lc(n, o, u, p) {
          var I = 0, O = n == null ? 0 : n.length;
          if (O === 0)
            return 0;
          o = u(o);
          for (var x = o !== o, k = o === null, L = cr(o), Z = o === r; I < O; ) {
            var J = Ao((I + O) / 2), ee = u(n[J]), ae = ee !== r, pe = ee === null, we = ee === ee, Oe = cr(ee);
            if (x)
              var ve = p || we;
            else Z ? ve = we && (p || ae) : k ? ve = we && ae && (p || !pe) : L ? ve = we && ae && !pe && (p || !Oe) : pe || Oe ? ve = !1 : ve = p ? ee <= o : ee < o;
            ve ? I = J + 1 : O = J;
          }
          return Wt(O, z);
        }
        function Yd(n, o) {
          for (var u = -1, p = n.length, I = 0, O = []; ++u < p; ) {
            var x = n[u], k = o ? o(x) : x;
            if (!u || !Rr(k, L)) {
              var L = k;
              O[I++] = x === 0 ? 0 : x;
            }
          }
          return O;
        }
        function Jd(n) {
          return typeof n == "number" ? n : cr(n) ? q : +n;
        }
        function ar(n) {
          if (typeof n == "string")
            return n;
          if (Ce(n))
            return ut(n, ar) + "";
          if (cr(n))
            return Od ? Od.call(n) : "";
          var o = n + "";
          return o == "0" && 1 / n == -Pe ? "-0" : o;
        }
        function hn(n, o, u) {
          var p = -1, I = mo, O = n.length, x = !0, k = [], L = k;
          if (u)
            x = !1, I = Ua;
          else if (O >= s) {
            var Z = o ? null : oI(n);
            if (Z)
              return _o(Z);
            x = !1, I = Si, L = new Rn();
          } else
            L = o ? [] : k;
          e:
            for (; ++p < O; ) {
              var J = n[p], ee = o ? o(J) : J;
              if (J = u || J !== 0 ? J : 0, x && ee === ee) {
                for (var ae = L.length; ae--; )
                  if (L[ae] === ee)
                    continue e;
                o && L.push(ee), k.push(J);
              } else I(L, ee, u) || (L !== k && L.push(ee), k.push(J));
            }
          return k;
        }
        function dc(n, o) {
          o = pn(o, n);
          var u = -1, p = o.length;
          if (!p)
            return !0;
          for (; ++u < p; ) {
            var I = Or(o[u]);
            if (I === "__proto__" && !ze.call(n, "__proto__") || (I === "constructor" || I === "prototype") && u < p - 1)
              return !1;
          }
          var O = Pf(n, o);
          return O == null || delete O[Or(Er(o))];
        }
        function Xd(n, o, u, p) {
          return ki(n, o, u(xn(n, o)), p);
        }
        function Lo(n, o, u, p) {
          for (var I = n.length, O = p ? I : -1; (p ? O-- : ++O < I) && o(n[O], O, n); )
            ;
          return u ? wr(n, p ? 0 : O, p ? O + 1 : I) : wr(n, p ? O + 1 : 0, p ? I : O);
        }
        function Qd(n, o) {
          var u = n;
          return u instanceof $e && (u = u.value()), qa(o, function(p, I) {
            return I.func.apply(I.thisArg, un([p], I.args));
          }, u);
        }
        function fc(n, o, u) {
          var p = n.length;
          if (p < 2)
            return p ? hn(n[0]) : [];
          for (var I = -1, O = W(p); ++I < p; )
            for (var x = n[I], k = -1; ++k < p; )
              k != I && (O[I] = Di(O[I] || x, n[k], o, u));
          return hn(xt(O, 1), o, u);
        }
        function ef(n, o, u) {
          for (var p = -1, I = n.length, O = o.length, x = {}; ++p < I; ) {
            var k = p < O ? o[p] : r;
            u(x, n[p], k);
          }
          return x;
        }
        function hc(n) {
          return yt(n) ? n : [];
        }
        function pc(n) {
          return typeof n == "function" ? n : tr;
        }
        function pn(n, o) {
          return Ce(n) ? n : bc(n, o) ? [n] : Rf(je(n));
        }
        var ZE = Re;
        function mn(n, o, u) {
          var p = n.length;
          return u = u === r ? p : u, !o && u >= p ? n : wr(n, o, u);
        }
        var tf = Mw || function(n) {
          return Dt.clearTimeout(n);
        };
        function rf(n, o) {
          if (o)
            return n.slice();
          var u = n.length, p = bd ? bd(u) : new n.constructor(u);
          return n.copy(p), p;
        }
        function mc(n) {
          var o = new n.constructor(n.byteLength);
          return new bo(o).set(new bo(n)), o;
        }
        function YE(n, o) {
          var u = o ? mc(n.buffer) : n.buffer;
          return new n.constructor(u, n.byteOffset, n.byteLength);
        }
        function JE(n) {
          var o = new n.constructor(n.source, Ul.exec(n));
          return o.lastIndex = n.lastIndex, o;
        }
        function XE(n) {
          return Oi ? He(Oi.call(n)) : {};
        }
        function nf(n, o) {
          var u = o ? mc(n.buffer) : n.buffer;
          return new n.constructor(u, n.byteOffset, n.length);
        }
        function of(n, o) {
          if (n !== o) {
            var u = n !== r, p = n === null, I = n === n, O = cr(n), x = o !== r, k = o === null, L = o === o, Z = cr(o);
            if (!k && !Z && !O && n > o || O && x && L && !k && !Z || p && x && L || !u && L || !I)
              return 1;
            if (!p && !O && !Z && n < o || Z && u && I && !p && !O || k && u && I || !x && I || !L)
              return -1;
          }
          return 0;
        }
        function QE(n, o, u) {
          for (var p = -1, I = n.criteria, O = o.criteria, x = I.length, k = u.length; ++p < x; ) {
            var L = of(I[p], O[p]);
            if (L) {
              if (p >= k)
                return L;
              var Z = u[p];
              return L * (Z == "desc" ? -1 : 1);
            }
          }
          return n.index - o.index;
        }
        function sf(n, o, u, p) {
          for (var I = -1, O = n.length, x = u.length, k = -1, L = o.length, Z = St(O - x, 0), J = W(L + Z), ee = !p; ++k < L; )
            J[k] = o[k];
          for (; ++I < x; )
            (ee || I < O) && (J[u[I]] = n[I]);
          for (; Z--; )
            J[k++] = n[I++];
          return J;
        }
        function af(n, o, u, p) {
          for (var I = -1, O = n.length, x = -1, k = u.length, L = -1, Z = o.length, J = St(O - k, 0), ee = W(J + Z), ae = !p; ++I < J; )
            ee[I] = n[I];
          for (var pe = I; ++L < Z; )
            ee[pe + L] = o[L];
          for (; ++x < k; )
            (ae || I < O) && (ee[pe + u[x]] = n[I++]);
          return ee;
        }
        function Xt(n, o) {
          var u = -1, p = n.length;
          for (o || (o = W(p)); ++u < p; )
            o[u] = n[u];
          return o;
        }
        function Fr(n, o, u, p) {
          var I = !u;
          u || (u = {});
          for (var O = -1, x = o.length; ++O < x; ) {
            var k = o[O], L = p ? p(u[k], n[k], k, u, n) : r;
            L === r && (L = n[k]), I ? Mr(u, k, L) : Ri(u, k, L);
          }
          return u;
        }
        function eI(n, o) {
          return Fr(n, Ic(n), o);
        }
        function tI(n, o) {
          return Fr(n, wf(n), o);
        }
        function Fo(n, o) {
          return function(u, p) {
            var I = Ce(u) ? sw : bE, O = o ? o() : {};
            return I(u, n, ye(p, 2), O);
          };
        }
        function ti(n) {
          return Re(function(o, u) {
            var p = -1, I = u.length, O = I > 1 ? u[I - 1] : r, x = I > 2 ? u[2] : r;
            for (O = n.length > 3 && typeof O == "function" ? (I--, O) : r, x && Gt(u[0], u[1], x) && (O = I < 3 ? r : O, I = 1), o = He(o); ++p < I; ) {
              var k = u[p];
              k && n(o, k, p, O);
            }
            return o;
          });
        }
        function cf(n, o) {
          return function(u, p) {
            if (u == null)
              return u;
            if (!Qt(u))
              return n(u, p);
            for (var I = u.length, O = o ? I : -1, x = He(u); (o ? O-- : ++O < I) && p(x[O], O, x) !== !1; )
              ;
            return u;
          };
        }
        function uf(n) {
          return function(o, u, p) {
            for (var I = -1, O = He(o), x = p(o), k = x.length; k--; ) {
              var L = x[n ? k : ++I];
              if (u(O[L], L, O) === !1)
                break;
            }
            return o;
          };
        }
        function rI(n, o, u) {
          var p = o & w, I = $i(n);
          function O() {
            var x = this && this !== Dt && this instanceof O ? I : n;
            return x.apply(p ? u : this, arguments);
          }
          return O;
        }
        function lf(n) {
          return function(o) {
            o = je(o);
            var u = Kn(o) ? Tr(o) : r, p = u ? u[0] : o.charAt(0), I = u ? mn(u, 1).join("") : o.slice(1);
            return p[n]() + I;
          };
        }
        function ri(n) {
          return function(o) {
            return qa(uh(ch(o).replace(Vy, "")), n, "");
          };
        }
        function $i(n) {
          return function() {
            var o = arguments;
            switch (o.length) {
              case 0:
                return new n();
              case 1:
                return new n(o[0]);
              case 2:
                return new n(o[0], o[1]);
              case 3:
                return new n(o[0], o[1], o[2]);
              case 4:
                return new n(o[0], o[1], o[2], o[3]);
              case 5:
                return new n(o[0], o[1], o[2], o[3], o[4]);
              case 6:
                return new n(o[0], o[1], o[2], o[3], o[4], o[5]);
              case 7:
                return new n(o[0], o[1], o[2], o[3], o[4], o[5], o[6]);
            }
            var u = ei(n.prototype), p = n.apply(u, o);
            return ht(p) ? p : u;
          };
        }
        function nI(n, o, u) {
          var p = $i(n);
          function I() {
            for (var O = arguments.length, x = W(O), k = O, L = ni(I); k--; )
              x[k] = arguments[k];
            var Z = O < 3 && x[0] !== L && x[O - 1] !== L ? [] : ln(x, L);
            if (O -= Z.length, O < u)
              return mf(
                n,
                o,
                Uo,
                I.placeholder,
                r,
                x,
                Z,
                r,
                r,
                u - O
              );
            var J = this && this !== Dt && this instanceof I ? p : n;
            return ir(J, this, x);
          }
          return I;
        }
        function df(n) {
          return function(o, u, p) {
            var I = He(o);
            if (!Qt(o)) {
              var O = ye(u, 3);
              o = At(o), u = function(k) {
                return O(I[k], k, I);
              };
            }
            var x = n(o, u, p);
            return x > -1 ? I[O ? o[x] : x] : r;
          };
        }
        function ff(n) {
          return Hr(function(o) {
            var u = o.length, p = u, I = vr.prototype.thru;
            for (n && o.reverse(); p--; ) {
              var O = o[p];
              if (typeof O != "function")
                throw new _r(c);
              if (I && !x && Wo(O) == "wrapper")
                var x = new vr([], !0);
            }
            for (p = x ? p : u; ++p < u; ) {
              O = o[p];
              var k = Wo(O), L = k == "wrapper" ? wc(O) : r;
              L && Sc(L[0]) && L[1] == (U | b | A | Y) && !L[4].length && L[9] == 1 ? x = x[Wo(L[0])].apply(x, L[3]) : x = O.length == 1 && Sc(O) ? x[k]() : x.thru(O);
            }
            return function() {
              var Z = arguments, J = Z[0];
              if (x && Z.length == 1 && Ce(J))
                return x.plant(J).value();
              for (var ee = 0, ae = u ? o[ee].apply(this, Z) : J; ++ee < u; )
                ae = o[ee].call(this, ae);
              return ae;
            };
          });
        }
        function Uo(n, o, u, p, I, O, x, k, L, Z) {
          var J = o & U, ee = o & w, ae = o & f, pe = o & (b | E), we = o & Q, Oe = ae ? r : $i(n);
          function ve() {
            for (var ke = arguments.length, Me = W(ke), ur = ke; ur--; )
              Me[ur] = arguments[ur];
            if (pe)
              var Kt = ni(ve), lr = mw(Me, Kt);
            if (p && (Me = sf(Me, p, I, pe)), O && (Me = af(Me, O, x, pe)), ke -= lr, pe && ke < Z) {
              var wt = ln(Me, Kt);
              return mf(
                n,
                o,
                Uo,
                ve.placeholder,
                u,
                Me,
                wt,
                k,
                L,
                Z - ke
              );
            }
            var Dr = ee ? u : this, Zr = ae ? Dr[n] : n;
            return ke = Me.length, k ? Me = bI(Me, k) : we && ke > 1 && Me.reverse(), J && L < ke && (Me.length = L), this && this !== Dt && this instanceof ve && (Zr = Oe || $i(Zr)), Zr.apply(Dr, Me);
          }
          return ve;
        }
        function hf(n, o) {
          return function(u, p) {
            return DE(u, n, o(p), {});
          };
        }
        function qo(n, o) {
          return function(u, p) {
            var I;
            if (u === r && p === r)
              return o;
            if (u !== r && (I = u), p !== r) {
              if (I === r)
                return p;
              typeof u == "string" || typeof p == "string" ? (u = ar(u), p = ar(p)) : (u = Jd(u), p = Jd(p)), I = n(u, p);
            }
            return I;
          };
        }
        function gc(n) {
          return Hr(function(o) {
            return o = ut(o, sr(ye())), Re(function(u) {
              var p = this;
              return n(o, function(I) {
                return ir(I, p, u);
              });
            });
          });
        }
        function zo(n, o) {
          o = o === r ? " " : ar(o);
          var u = o.length;
          if (u < 2)
            return u ? uc(o, n) : o;
          var p = uc(o, To(n / Zn(o)));
          return Kn(o) ? mn(Tr(p), 0, n).join("") : p.slice(0, n);
        }
        function iI(n, o, u, p) {
          var I = o & w, O = $i(n);
          function x() {
            for (var k = -1, L = arguments.length, Z = -1, J = p.length, ee = W(J + L), ae = this && this !== Dt && this instanceof x ? O : n; ++Z < J; )
              ee[Z] = p[Z];
            for (; L--; )
              ee[Z++] = arguments[++k];
            return ir(ae, I ? u : this, ee);
          }
          return x;
        }
        function pf(n) {
          return function(o, u, p) {
            return p && typeof p != "number" && Gt(o, u, p) && (u = p = r), o = Kr(o), u === r ? (u = o, o = 0) : u = Kr(u), p = p === r ? o < u ? 1 : -1 : Kr(p), WE(o, u, p, n);
          };
        }
        function jo(n) {
          return function(o, u) {
            return typeof o == "string" && typeof u == "string" || (o = Ir(o), u = Ir(u)), n(o, u);
          };
        }
        function mf(n, o, u, p, I, O, x, k, L, Z) {
          var J = o & b, ee = J ? x : r, ae = J ? r : x, pe = J ? O : r, we = J ? r : O;
          o |= J ? A : R, o &= ~(J ? R : A), o & _ || (o &= -4);
          var Oe = [
            n,
            o,
            I,
            pe,
            ee,
            we,
            ae,
            k,
            L,
            Z
          ], ve = u.apply(r, Oe);
          return Sc(n) && Tf(ve, Oe), ve.placeholder = p, Af(ve, n, o);
        }
        function _c(n) {
          var o = bt[n];
          return function(u, p) {
            if (u = Ir(u), p = p == null ? 0 : Wt(Te(p), 292), p && Td(u)) {
              var I = (je(u) + "e").split("e"), O = o(I[0] + "e" + (+I[1] + p));
              return I = (je(O) + "e").split("e"), +(I[0] + "e" + (+I[1] - p));
            }
            return o(u);
          };
        }
        var oI = Xn && 1 / _o(new Xn([, -0]))[1] == Pe ? function(n) {
          return new Xn(n);
        } : qc;
        function gf(n) {
          return function(o) {
            var u = Bt(o);
            return u == ue ? Ga(o) : u == Pt ? Iw(o) : pw(o, n(o));
          };
        }
        function Br(n, o, u, p, I, O, x, k) {
          var L = o & f;
          if (!L && typeof n != "function")
            throw new _r(c);
          var Z = p ? p.length : 0;
          if (Z || (o &= -97, p = I = r), x = x === r ? x : St(Te(x), 0), k = k === r ? k : Te(k), Z -= I ? I.length : 0, o & R) {
            var J = p, ee = I;
            p = I = r;
          }
          var ae = L ? r : wc(n), pe = [
            n,
            o,
            u,
            p,
            I,
            J,
            ee,
            O,
            x,
            k
          ];
          if (ae && wI(pe, ae), n = pe[0], o = pe[1], u = pe[2], p = pe[3], I = pe[4], k = pe[9] = pe[9] === r ? L ? 0 : n.length : St(pe[9] - Z, 0), !k && o & (b | E) && (o &= -25), !o || o == w)
            var we = rI(n, o, u);
          else o == b || o == E ? we = nI(n, o, k) : (o == A || o == (w | A)) && !I.length ? we = iI(n, o, u, p) : we = Uo.apply(r, pe);
          var Oe = ae ? Zd : Tf;
          return Af(Oe(we, pe), n, o);
        }
        function _f(n, o, u, p) {
          return n === r || Rr(n, Jn[u]) && !ze.call(p, u) ? o : n;
        }
        function vf(n, o, u, p, I, O) {
          return ht(n) && ht(o) && (O.set(o, n), $o(n, o, r, vf, O), O.delete(o)), n;
        }
        function sI(n) {
          return Fi(n) ? r : n;
        }
        function yf(n, o, u, p, I, O) {
          var x = u & P, k = n.length, L = o.length;
          if (k != L && !(x && L > k))
            return !1;
          var Z = O.get(n), J = O.get(o);
          if (Z && J)
            return Z == o && J == n;
          var ee = -1, ae = !0, pe = u & S ? new Rn() : r;
          for (O.set(n, o), O.set(o, n); ++ee < k; ) {
            var we = n[ee], Oe = o[ee];
            if (p)
              var ve = x ? p(Oe, we, ee, o, n, O) : p(we, Oe, ee, n, o, O);
            if (ve !== r) {
              if (ve)
                continue;
              ae = !1;
              break;
            }
            if (pe) {
              if (!za(o, function(ke, Me) {
                if (!Si(pe, Me) && (we === ke || I(we, ke, u, p, O)))
                  return pe.push(Me);
              })) {
                ae = !1;
                break;
              }
            } else if (!(we === Oe || I(we, Oe, u, p, O))) {
              ae = !1;
              break;
            }
          }
          return O.delete(n), O.delete(o), ae;
        }
        function aI(n, o, u, p, I, O, x) {
          switch (u) {
            case zr:
              if (n.byteLength != o.byteLength || n.byteOffset != o.byteOffset)
                return !1;
              n = n.buffer, o = o.buffer;
            case an:
              return !(n.byteLength != o.byteLength || !O(new bo(n), new bo(o)));
            case Ne:
            case Ae:
            case be:
              return Rr(+n, +o);
            case j:
              return n.name == o.name && n.message == o.message;
            case ft:
            case Tt:
              return n == o + "";
            case ue:
              var k = Ga;
            case Pt:
              var L = p & P;
              if (k || (k = _o), n.size != o.size && !L)
                return !1;
              var Z = x.get(n);
              if (Z)
                return Z == o;
              p |= S, x.set(n, o);
              var J = yf(k(n), k(o), p, I, O, x);
              return x.delete(n), J;
            case sn:
              if (Oi)
                return Oi.call(n) == Oi.call(o);
          }
          return !1;
        }
        function cI(n, o, u, p, I, O) {
          var x = u & P, k = vc(n), L = k.length, Z = vc(o), J = Z.length;
          if (L != J && !x)
            return !1;
          for (var ee = L; ee--; ) {
            var ae = k[ee];
            if (!(x ? ae in o : ze.call(o, ae)))
              return !1;
          }
          var pe = O.get(n), we = O.get(o);
          if (pe && we)
            return pe == o && we == n;
          var Oe = !0;
          O.set(n, o), O.set(o, n);
          for (var ve = x; ++ee < L; ) {
            ae = k[ee];
            var ke = n[ae], Me = o[ae];
            if (p)
              var ur = x ? p(Me, ke, ae, o, n, O) : p(ke, Me, ae, n, o, O);
            if (!(ur === r ? ke === Me || I(ke, Me, u, p, O) : ur)) {
              Oe = !1;
              break;
            }
            ve || (ve = ae == "constructor");
          }
          if (Oe && !ve) {
            var Kt = n.constructor, lr = o.constructor;
            Kt != lr && "constructor" in n && "constructor" in o && !(typeof Kt == "function" && Kt instanceof Kt && typeof lr == "function" && lr instanceof lr) && (Oe = !1);
          }
          return O.delete(n), O.delete(o), Oe;
        }
        function Hr(n) {
          return Pc(Cf(n, r, kf), n + "");
        }
        function vc(n) {
          return Fd(n, At, Ic);
        }
        function yc(n) {
          return Fd(n, er, wf);
        }
        var wc = Oo ? function(n) {
          return Oo.get(n);
        } : qc;
        function Wo(n) {
          for (var o = n.name + "", u = Qn[o], p = ze.call(Qn, o) ? u.length : 0; p--; ) {
            var I = u[p], O = I.func;
            if (O == null || O == n)
              return I.name;
          }
          return o;
        }
        function ni(n) {
          var o = ze.call(T, "placeholder") ? T : n;
          return o.placeholder;
        }
        function ye() {
          var n = T.iteratee || Fc;
          return n = n === Fc ? zd : n, arguments.length ? n(arguments[0], arguments[1]) : n;
        }
        function Bo(n, o) {
          var u = n.__data__;
          return gI(o) ? u[typeof o == "string" ? "string" : "hash"] : u.map;
        }
        function Ec(n) {
          for (var o = At(n), u = o.length; u--; ) {
            var p = o[u], I = n[p];
            o[u] = [p, I, bf(I)];
          }
          return o;
        }
        function Nn(n, o) {
          var u = yw(n, o);
          return qd(u) ? u : r;
        }
        function uI(n) {
          var o = ze.call(n, An), u = n[An];
          try {
            n[An] = r;
            var p = !0;
          } catch {
          }
          var I = Eo.call(n);
          return p && (o ? n[An] = u : delete n[An]), I;
        }
        var Ic = Za ? function(n) {
          return n == null ? [] : (n = He(n), cn(Za(n), function(o) {
            return Cd.call(n, o);
          }));
        } : zc, wf = Za ? function(n) {
          for (var o = []; n; )
            un(o, Ic(n)), n = So(n);
          return o;
        } : zc, Bt = Vt;
        (Ya && Bt(new Ya(new ArrayBuffer(1))) != zr || Pi && Bt(new Pi()) != ue || Ja && Bt(Ja.resolve()) != Rt || Xn && Bt(new Xn()) != Pt || Ti && Bt(new Ti()) != Pr) && (Bt = function(n) {
          var o = Vt(n), u = o == vt ? n.constructor : r, p = u ? kn(u) : "";
          if (p)
            switch (p) {
              case Hw:
                return zr;
              case Vw:
                return ue;
              case Gw:
                return Rt;
              case Kw:
                return Pt;
              case Zw:
                return Pr;
            }
          return o;
        });
        function lI(n, o, u) {
          for (var p = -1, I = u.length; ++p < I; ) {
            var O = u[p], x = O.size;
            switch (O.type) {
              case "drop":
                n += x;
                break;
              case "dropRight":
                o -= x;
                break;
              case "take":
                o = Wt(o, n + x);
                break;
              case "takeRight":
                n = St(n, o - x);
                break;
            }
          }
          return { start: n, end: o };
        }
        function dI(n) {
          var o = n.match(vy);
          return o ? o[1].split(yy) : [];
        }
        function Ef(n, o, u) {
          o = pn(o, n);
          for (var p = -1, I = o.length, O = !1; ++p < I; ) {
            var x = Or(o[p]);
            if (!(O = n != null && u(n, x)))
              break;
            n = n[x];
          }
          return O || ++p != I ? O : (I = n == null ? 0 : n.length, !!I && Jo(I) && Vr(x, I) && (Ce(n) || $n(n)));
        }
        function fI(n) {
          var o = n.length, u = new n.constructor(o);
          return o && typeof n[0] == "string" && ze.call(n, "index") && (u.index = n.index, u.input = n.input), u;
        }
        function If(n) {
          return typeof n.constructor == "function" && !Mi(n) ? ei(So(n)) : {};
        }
        function hI(n, o, u) {
          var p = n.constructor;
          switch (o) {
            case an:
              return mc(n);
            case Ne:
            case Ae:
              return new p(+n);
            case zr:
              return YE(n, u);
            case bi:
            case Ia:
            case ba:
            case Sa:
            case Ca:
            case Pa:
            case Ta:
            case Aa:
            case Oa:
              return nf(n, u);
            case ue:
              return new p();
            case be:
            case Tt:
              return new p(n);
            case ft:
              return JE(n);
            case Pt:
              return new p();
            case sn:
              return XE(n);
          }
        }
        function pI(n, o) {
          var u = o.length;
          if (!u)
            return n;
          var p = u - 1;
          return o[p] = (u > 1 ? "& " : "") + o[p], o = o.join(u > 2 ? ", " : " "), n.replace(_y, `{
/* [wrapped with ` + o + `] */
`);
        }
        function mI(n) {
          return Ce(n) || $n(n) || !!(Pd && n && n[Pd]);
        }
        function Vr(n, o) {
          var u = typeof n;
          return o = o ?? ct, !!o && (u == "number" || u != "symbol" && Ty.test(n)) && n > -1 && n % 1 == 0 && n < o;
        }
        function Gt(n, o, u) {
          if (!ht(u))
            return !1;
          var p = typeof o;
          return (p == "number" ? Qt(u) && Vr(o, u.length) : p == "string" && o in u) ? Rr(u[o], n) : !1;
        }
        function bc(n, o) {
          if (Ce(n))
            return !1;
          var u = typeof n;
          return u == "number" || u == "symbol" || u == "boolean" || n == null || cr(n) ? !0 : hy.test(n) || !fy.test(n) || o != null && n in He(o);
        }
        function gI(n) {
          var o = typeof n;
          return o == "string" || o == "number" || o == "symbol" || o == "boolean" ? n !== "__proto__" : n === null;
        }
        function Sc(n) {
          var o = Wo(n), u = T[o];
          if (typeof u != "function" || !(o in $e.prototype))
            return !1;
          if (n === u)
            return !0;
          var p = wc(u);
          return !!p && n === p[0];
        }
        function _I(n) {
          return !!Id && Id in n;
        }
        var vI = yo ? Gr : jc;
        function Mi(n) {
          var o = n && n.constructor, u = typeof o == "function" && o.prototype || Jn;
          return n === u;
        }
        function bf(n) {
          return n === n && !ht(n);
        }
        function Sf(n, o) {
          return function(u) {
            return u == null ? !1 : u[n] === o && (o !== r || n in He(u));
          };
        }
        function yI(n) {
          var o = Zo(n, function(p) {
            return u.size === h && u.clear(), p;
          }), u = o.cache;
          return o;
        }
        function wI(n, o) {
          var u = n[1], p = o[1], I = u | p, O = I < (w | f | U), x = p == U && u == b || p == U && u == Y && n[7].length <= o[8] || p == (U | Y) && o[7].length <= o[8] && u == b;
          if (!(O || x))
            return n;
          p & w && (n[2] = o[2], I |= u & w ? 0 : _);
          var k = o[3];
          if (k) {
            var L = n[3];
            n[3] = L ? sf(L, k, o[4]) : k, n[4] = L ? ln(n[3], y) : o[4];
          }
          return k = o[5], k && (L = n[5], n[5] = L ? af(L, k, o[6]) : k, n[6] = L ? ln(n[5], y) : o[6]), k = o[7], k && (n[7] = k), p & U && (n[8] = n[8] == null ? o[8] : Wt(n[8], o[8])), n[9] == null && (n[9] = o[9]), n[0] = o[0], n[1] = I, n;
        }
        function EI(n) {
          var o = [];
          if (n != null)
            for (var u in He(n))
              o.push(u);
          return o;
        }
        function II(n) {
          return Eo.call(n);
        }
        function Cf(n, o, u) {
          return o = St(o === r ? n.length - 1 : o, 0), function() {
            for (var p = arguments, I = -1, O = St(p.length - o, 0), x = W(O); ++I < O; )
              x[I] = p[o + I];
            I = -1;
            for (var k = W(o + 1); ++I < o; )
              k[I] = p[I];
            return k[o] = u(x), ir(n, this, k);
          };
        }
        function Pf(n, o) {
          return o.length < 2 ? n : xn(n, wr(o, 0, -1));
        }
        function bI(n, o) {
          for (var u = n.length, p = Wt(o.length, u), I = Xt(n); p--; ) {
            var O = o[p];
            n[p] = Vr(O, u) ? I[O] : r;
          }
          return n;
        }
        function Cc(n, o) {
          if (!(o === "constructor" && typeof n[o] == "function") && o != "__proto__")
            return n[o];
        }
        var Tf = Of(Zd), Li = Fw || function(n, o) {
          return Dt.setTimeout(n, o);
        }, Pc = Of(VE);
        function Af(n, o, u) {
          var p = o + "";
          return Pc(n, pI(p, SI(dI(p), u)));
        }
        function Of(n) {
          var o = 0, u = 0;
          return function() {
            var p = jw(), I = se - (p - u);
            if (u = p, I > 0) {
              if (++o >= ie)
                return arguments[0];
            } else
              o = 0;
            return n.apply(r, arguments);
          };
        }
        function Ho(n, o) {
          var u = -1, p = n.length, I = p - 1;
          for (o = o === r ? p : o; ++u < o; ) {
            var O = cc(u, I), x = n[O];
            n[O] = n[u], n[u] = x;
          }
          return n.length = o, n;
        }
        var Rf = yI(function(n) {
          var o = [];
          return n.charCodeAt(0) === 46 && o.push(""), n.replace(py, function(u, p, I, O) {
            o.push(I ? O.replace(Ey, "$1") : p || u);
          }), o;
        });
        function Or(n) {
          if (typeof n == "string" || cr(n))
            return n;
          var o = n + "";
          return o == "0" && 1 / n == -Pe ? "-0" : o;
        }
        function kn(n) {
          if (n != null) {
            try {
              return wo.call(n);
            } catch {
            }
            try {
              return n + "";
            } catch {
            }
          }
          return "";
        }
        function SI(n, o) {
          return or(N, function(u) {
            var p = "_." + u[0];
            o & u[1] && !mo(n, p) && n.push(p);
          }), n.sort();
        }
        function Df(n) {
          if (n instanceof $e)
            return n.clone();
          var o = new vr(n.__wrapped__, n.__chain__);
          return o.__actions__ = Xt(n.__actions__), o.__index__ = n.__index__, o.__values__ = n.__values__, o;
        }
        function CI(n, o, u) {
          (u ? Gt(n, o, u) : o === r) ? o = 1 : o = St(Te(o), 0);
          var p = n == null ? 0 : n.length;
          if (!p || o < 1)
            return [];
          for (var I = 0, O = 0, x = W(To(p / o)); I < p; )
            x[O++] = wr(n, I, I += o);
          return x;
        }
        function PI(n) {
          for (var o = -1, u = n == null ? 0 : n.length, p = 0, I = []; ++o < u; ) {
            var O = n[o];
            O && (I[p++] = O);
          }
          return I;
        }
        function TI() {
          var n = arguments.length;
          if (!n)
            return [];
          for (var o = W(n - 1), u = arguments[0], p = n; p--; )
            o[p - 1] = arguments[p];
          return un(Ce(u) ? Xt(u) : [u], xt(o, 1));
        }
        var AI = Re(function(n, o) {
          return yt(n) ? Di(n, xt(o, 1, yt, !0)) : [];
        }), OI = Re(function(n, o) {
          var u = Er(o);
          return yt(u) && (u = r), yt(n) ? Di(n, xt(o, 1, yt, !0), ye(u, 2)) : [];
        }), RI = Re(function(n, o) {
          var u = Er(o);
          return yt(u) && (u = r), yt(n) ? Di(n, xt(o, 1, yt, !0), r, u) : [];
        });
        function DI(n, o, u) {
          var p = n == null ? 0 : n.length;
          return p ? (o = u || o === r ? 1 : Te(o), wr(n, o < 0 ? 0 : o, p)) : [];
        }
        function xI(n, o, u) {
          var p = n == null ? 0 : n.length;
          return p ? (o = u || o === r ? 1 : Te(o), o = p - o, wr(n, 0, o < 0 ? 0 : o)) : [];
        }
        function NI(n, o) {
          return n && n.length ? Lo(n, ye(o, 3), !0, !0) : [];
        }
        function kI(n, o) {
          return n && n.length ? Lo(n, ye(o, 3), !0) : [];
        }
        function $I(n, o, u, p) {
          var I = n == null ? 0 : n.length;
          return I ? (u && typeof u != "number" && Gt(n, o, u) && (u = 0, p = I), TE(n, o, u, p)) : [];
        }
        function xf(n, o, u) {
          var p = n == null ? 0 : n.length;
          if (!p)
            return -1;
          var I = u == null ? 0 : Te(u);
          return I < 0 && (I = St(p + I, 0)), go(n, ye(o, 3), I);
        }
        function Nf(n, o, u) {
          var p = n == null ? 0 : n.length;
          if (!p)
            return -1;
          var I = p - 1;
          return u !== r && (I = Te(u), I = u < 0 ? St(p + I, 0) : Wt(I, p - 1)), go(n, ye(o, 3), I, !0);
        }
        function kf(n) {
          var o = n == null ? 0 : n.length;
          return o ? xt(n, 1) : [];
        }
        function MI(n) {
          var o = n == null ? 0 : n.length;
          return o ? xt(n, Pe) : [];
        }
        function LI(n, o) {
          var u = n == null ? 0 : n.length;
          return u ? (o = o === r ? 1 : Te(o), xt(n, o)) : [];
        }
        function FI(n) {
          for (var o = -1, u = n == null ? 0 : n.length, p = {}; ++o < u; ) {
            var I = n[o];
            Mr(p, I[0], I[1]);
          }
          return p;
        }
        function $f(n) {
          return n && n.length ? n[0] : r;
        }
        function UI(n, o, u) {
          var p = n == null ? 0 : n.length;
          if (!p)
            return -1;
          var I = u == null ? 0 : Te(u);
          return I < 0 && (I = St(p + I, 0)), Gn(n, o, I);
        }
        function qI(n) {
          var o = n == null ? 0 : n.length;
          return o ? wr(n, 0, -1) : [];
        }
        var zI = Re(function(n) {
          var o = ut(n, hc);
          return o.length && o[0] === n[0] ? nc(o) : [];
        }), jI = Re(function(n) {
          var o = Er(n), u = ut(n, hc);
          return o === Er(u) ? o = r : u.pop(), u.length && u[0] === n[0] ? nc(u, ye(o, 2)) : [];
        }), WI = Re(function(n) {
          var o = Er(n), u = ut(n, hc);
          return o = typeof o == "function" ? o : r, o && u.pop(), u.length && u[0] === n[0] ? nc(u, r, o) : [];
        });
        function BI(n, o) {
          return n == null ? "" : qw.call(n, o);
        }
        function Er(n) {
          var o = n == null ? 0 : n.length;
          return o ? n[o - 1] : r;
        }
        function HI(n, o, u) {
          var p = n == null ? 0 : n.length;
          if (!p)
            return -1;
          var I = p;
          return u !== r && (I = Te(u), I = I < 0 ? St(p + I, 0) : Wt(I, p - 1)), o === o ? Sw(n, o, I) : go(n, pd, I, !0);
        }
        function VI(n, o) {
          return n && n.length ? Hd(n, Te(o)) : r;
        }
        var GI = Re(Mf);
        function Mf(n, o) {
          return n && n.length && o && o.length ? ac(n, o) : n;
        }
        function KI(n, o, u) {
          return n && n.length && o && o.length ? ac(n, o, ye(u, 2)) : n;
        }
        function ZI(n, o, u) {
          return n && n.length && o && o.length ? ac(n, o, r, u) : n;
        }
        var YI = Hr(function(n, o) {
          var u = n == null ? 0 : n.length, p = Qa(n, o);
          return Kd(n, ut(o, function(I) {
            return Vr(I, u) ? +I : I;
          }).sort(of)), p;
        });
        function JI(n, o) {
          var u = [];
          if (!(n && n.length))
            return u;
          var p = -1, I = [], O = n.length;
          for (o = ye(o, 3); ++p < O; ) {
            var x = n[p];
            o(x, p, n) && (u.push(x), I.push(p));
          }
          return Kd(n, I), u;
        }
        function Tc(n) {
          return n == null ? n : Bw.call(n);
        }
        function XI(n, o, u) {
          var p = n == null ? 0 : n.length;
          return p ? (u && typeof u != "number" && Gt(n, o, u) ? (o = 0, u = p) : (o = o == null ? 0 : Te(o), u = u === r ? p : Te(u)), wr(n, o, u)) : [];
        }
        function QI(n, o) {
          return Mo(n, o);
        }
        function eb(n, o, u) {
          return lc(n, o, ye(u, 2));
        }
        function tb(n, o) {
          var u = n == null ? 0 : n.length;
          if (u) {
            var p = Mo(n, o);
            if (p < u && Rr(n[p], o))
              return p;
          }
          return -1;
        }
        function rb(n, o) {
          return Mo(n, o, !0);
        }
        function nb(n, o, u) {
          return lc(n, o, ye(u, 2), !0);
        }
        function ib(n, o) {
          var u = n == null ? 0 : n.length;
          if (u) {
            var p = Mo(n, o, !0) - 1;
            if (Rr(n[p], o))
              return p;
          }
          return -1;
        }
        function ob(n) {
          return n && n.length ? Yd(n) : [];
        }
        function sb(n, o) {
          return n && n.length ? Yd(n, ye(o, 2)) : [];
        }
        function ab(n) {
          var o = n == null ? 0 : n.length;
          return o ? wr(n, 1, o) : [];
        }
        function cb(n, o, u) {
          return n && n.length ? (o = u || o === r ? 1 : Te(o), wr(n, 0, o < 0 ? 0 : o)) : [];
        }
        function ub(n, o, u) {
          var p = n == null ? 0 : n.length;
          return p ? (o = u || o === r ? 1 : Te(o), o = p - o, wr(n, o < 0 ? 0 : o, p)) : [];
        }
        function lb(n, o) {
          return n && n.length ? Lo(n, ye(o, 3), !1, !0) : [];
        }
        function db(n, o) {
          return n && n.length ? Lo(n, ye(o, 3)) : [];
        }
        var fb = Re(function(n) {
          return hn(xt(n, 1, yt, !0));
        }), hb = Re(function(n) {
          var o = Er(n);
          return yt(o) && (o = r), hn(xt(n, 1, yt, !0), ye(o, 2));
        }), pb = Re(function(n) {
          var o = Er(n);
          return o = typeof o == "function" ? o : r, hn(xt(n, 1, yt, !0), r, o);
        });
        function mb(n) {
          return n && n.length ? hn(n) : [];
        }
        function gb(n, o) {
          return n && n.length ? hn(n, ye(o, 2)) : [];
        }
        function _b(n, o) {
          return o = typeof o == "function" ? o : r, n && n.length ? hn(n, r, o) : [];
        }
        function Ac(n) {
          if (!(n && n.length))
            return [];
          var o = 0;
          return n = cn(n, function(u) {
            if (yt(u))
              return o = St(u.length, o), !0;
          }), Ha(o, function(u) {
            return ut(n, ja(u));
          });
        }
        function Lf(n, o) {
          if (!(n && n.length))
            return [];
          var u = Ac(n);
          return o == null ? u : ut(u, function(p) {
            return ir(o, r, p);
          });
        }
        var vb = Re(function(n, o) {
          return yt(n) ? Di(n, o) : [];
        }), yb = Re(function(n) {
          return fc(cn(n, yt));
        }), wb = Re(function(n) {
          var o = Er(n);
          return yt(o) && (o = r), fc(cn(n, yt), ye(o, 2));
        }), Eb = Re(function(n) {
          var o = Er(n);
          return o = typeof o == "function" ? o : r, fc(cn(n, yt), r, o);
        }), Ib = Re(Ac);
        function bb(n, o) {
          return ef(n || [], o || [], Ri);
        }
        function Sb(n, o) {
          return ef(n || [], o || [], ki);
        }
        var Cb = Re(function(n) {
          var o = n.length, u = o > 1 ? n[o - 1] : r;
          return u = typeof u == "function" ? (n.pop(), u) : r, Lf(n, u);
        });
        function Ff(n) {
          var o = T(n);
          return o.__chain__ = !0, o;
        }
        function Pb(n, o) {
          return o(n), n;
        }
        function Vo(n, o) {
          return o(n);
        }
        var Tb = Hr(function(n) {
          var o = n.length, u = o ? n[0] : 0, p = this.__wrapped__, I = function(O) {
            return Qa(O, n);
          };
          return o > 1 || this.__actions__.length || !(p instanceof $e) || !Vr(u) ? this.thru(I) : (p = p.slice(u, +u + (o ? 1 : 0)), p.__actions__.push({
            func: Vo,
            args: [I],
            thisArg: r
          }), new vr(p, this.__chain__).thru(function(O) {
            return o && !O.length && O.push(r), O;
          }));
        });
        function Ab() {
          return Ff(this);
        }
        function Ob() {
          return new vr(this.value(), this.__chain__);
        }
        function Rb() {
          this.__values__ === r && (this.__values__ = Xf(this.value()));
          var n = this.__index__ >= this.__values__.length, o = n ? r : this.__values__[this.__index__++];
          return { done: n, value: o };
        }
        function Db() {
          return this;
        }
        function xb(n) {
          for (var o, u = this; u instanceof Do; ) {
            var p = Df(u);
            p.__index__ = 0, p.__values__ = r, o ? I.__wrapped__ = p : o = p;
            var I = p;
            u = u.__wrapped__;
          }
          return I.__wrapped__ = n, o;
        }
        function Nb() {
          var n = this.__wrapped__;
          if (n instanceof $e) {
            var o = n;
            return this.__actions__.length && (o = new $e(this)), o = o.reverse(), o.__actions__.push({
              func: Vo,
              args: [Tc],
              thisArg: r
            }), new vr(o, this.__chain__);
          }
          return this.thru(Tc);
        }
        function kb() {
          return Qd(this.__wrapped__, this.__actions__);
        }
        var $b = Fo(function(n, o, u) {
          ze.call(n, u) ? ++n[u] : Mr(n, u, 1);
        });
        function Mb(n, o, u) {
          var p = Ce(n) ? fd : PE;
          return u && Gt(n, o, u) && (o = r), p(n, ye(o, 3));
        }
        function Lb(n, o) {
          var u = Ce(n) ? cn : Md;
          return u(n, ye(o, 3));
        }
        var Fb = df(xf), Ub = df(Nf);
        function qb(n, o) {
          return xt(Go(n, o), 1);
        }
        function zb(n, o) {
          return xt(Go(n, o), Pe);
        }
        function jb(n, o, u) {
          return u = u === r ? 1 : Te(u), xt(Go(n, o), u);
        }
        function Uf(n, o) {
          var u = Ce(n) ? or : fn;
          return u(n, ye(o, 3));
        }
        function qf(n, o) {
          var u = Ce(n) ? aw : $d;
          return u(n, ye(o, 3));
        }
        var Wb = Fo(function(n, o, u) {
          ze.call(n, u) ? n[u].push(o) : Mr(n, u, [o]);
        });
        function Bb(n, o, u, p) {
          n = Qt(n) ? n : oi(n), u = u && !p ? Te(u) : 0;
          var I = n.length;
          return u < 0 && (u = St(I + u, 0)), Xo(n) ? u <= I && n.indexOf(o, u) > -1 : !!I && Gn(n, o, u) > -1;
        }
        var Hb = Re(function(n, o, u) {
          var p = -1, I = typeof o == "function", O = Qt(n) ? W(n.length) : [];
          return fn(n, function(x) {
            O[++p] = I ? ir(o, x, u) : xi(x, o, u);
          }), O;
        }), Vb = Fo(function(n, o, u) {
          Mr(n, u, o);
        });
        function Go(n, o) {
          var u = Ce(n) ? ut : jd;
          return u(n, ye(o, 3));
        }
        function Gb(n, o, u, p) {
          return n == null ? [] : (Ce(o) || (o = o == null ? [] : [o]), u = p ? r : u, Ce(u) || (u = u == null ? [] : [u]), Vd(n, o, u));
        }
        var Kb = Fo(function(n, o, u) {
          n[u ? 0 : 1].push(o);
        }, function() {
          return [[], []];
        });
        function Zb(n, o, u) {
          var p = Ce(n) ? qa : gd, I = arguments.length < 3;
          return p(n, ye(o, 4), u, I, fn);
        }
        function Yb(n, o, u) {
          var p = Ce(n) ? cw : gd, I = arguments.length < 3;
          return p(n, ye(o, 4), u, I, $d);
        }
        function Jb(n, o) {
          var u = Ce(n) ? cn : Md;
          return u(n, Yo(ye(o, 3)));
        }
        function Xb(n) {
          var o = Ce(n) ? Dd : BE;
          return o(n);
        }
        function Qb(n, o, u) {
          (u ? Gt(n, o, u) : o === r) ? o = 1 : o = Te(o);
          var p = Ce(n) ? EE : HE;
          return p(n, o);
        }
        function eS(n) {
          var o = Ce(n) ? IE : GE;
          return o(n);
        }
        function tS(n) {
          if (n == null)
            return 0;
          if (Qt(n))
            return Xo(n) ? Zn(n) : n.length;
          var o = Bt(n);
          return o == ue || o == Pt ? n.size : oc(n).length;
        }
        function rS(n, o, u) {
          var p = Ce(n) ? za : KE;
          return u && Gt(n, o, u) && (o = r), p(n, ye(o, 3));
        }
        var nS = Re(function(n, o) {
          if (n == null)
            return [];
          var u = o.length;
          return u > 1 && Gt(n, o[0], o[1]) ? o = [] : u > 2 && Gt(o[0], o[1], o[2]) && (o = [o[0]]), Vd(n, xt(o, 1), []);
        }), Ko = Lw || function() {
          return Dt.Date.now();
        };
        function iS(n, o) {
          if (typeof o != "function")
            throw new _r(c);
          return n = Te(n), function() {
            if (--n < 1)
              return o.apply(this, arguments);
          };
        }
        function zf(n, o, u) {
          return o = u ? r : o, o = n && o == null ? n.length : o, Br(n, U, r, r, r, r, o);
        }
        function jf(n, o) {
          var u;
          if (typeof o != "function")
            throw new _r(c);
          return n = Te(n), function() {
            return --n > 0 && (u = o.apply(this, arguments)), n <= 1 && (o = r), u;
          };
        }
        var Oc = Re(function(n, o, u) {
          var p = w;
          if (u.length) {
            var I = ln(u, ni(Oc));
            p |= A;
          }
          return Br(n, p, o, u, I);
        }), Wf = Re(function(n, o, u) {
          var p = w | f;
          if (u.length) {
            var I = ln(u, ni(Wf));
            p |= A;
          }
          return Br(o, p, n, u, I);
        });
        function Bf(n, o, u) {
          o = u ? r : o;
          var p = Br(n, b, r, r, r, r, r, o);
          return p.placeholder = Bf.placeholder, p;
        }
        function Hf(n, o, u) {
          o = u ? r : o;
          var p = Br(n, E, r, r, r, r, r, o);
          return p.placeholder = Hf.placeholder, p;
        }
        function Vf(n, o, u) {
          var p, I, O, x, k, L, Z = 0, J = !1, ee = !1, ae = !0;
          if (typeof n != "function")
            throw new _r(c);
          o = Ir(o) || 0, ht(u) && (J = !!u.leading, ee = "maxWait" in u, O = ee ? St(Ir(u.maxWait) || 0, o) : O, ae = "trailing" in u ? !!u.trailing : ae);
          function pe(wt) {
            var Dr = p, Zr = I;
            return p = I = r, Z = wt, x = n.apply(Zr, Dr), x;
          }
          function we(wt) {
            return Z = wt, k = Li(ke, o), J ? pe(wt) : x;
          }
          function Oe(wt) {
            var Dr = wt - L, Zr = wt - Z, fh = o - Dr;
            return ee ? Wt(fh, O - Zr) : fh;
          }
          function ve(wt) {
            var Dr = wt - L, Zr = wt - Z;
            return L === r || Dr >= o || Dr < 0 || ee && Zr >= O;
          }
          function ke() {
            var wt = Ko();
            if (ve(wt))
              return Me(wt);
            k = Li(ke, Oe(wt));
          }
          function Me(wt) {
            return k = r, ae && p ? pe(wt) : (p = I = r, x);
          }
          function ur() {
            k !== r && tf(k), Z = 0, p = L = I = k = r;
          }
          function Kt() {
            return k === r ? x : Me(Ko());
          }
          function lr() {
            var wt = Ko(), Dr = ve(wt);
            if (p = arguments, I = this, L = wt, Dr) {
              if (k === r)
                return we(L);
              if (ee)
                return tf(k), k = Li(ke, o), pe(L);
            }
            return k === r && (k = Li(ke, o)), x;
          }
          return lr.cancel = ur, lr.flush = Kt, lr;
        }
        var oS = Re(function(n, o) {
          return kd(n, 1, o);
        }), sS = Re(function(n, o, u) {
          return kd(n, Ir(o) || 0, u);
        });
        function aS(n) {
          return Br(n, Q);
        }
        function Zo(n, o) {
          if (typeof n != "function" || o != null && typeof o != "function")
            throw new _r(c);
          var u = function() {
            var p = arguments, I = o ? o.apply(this, p) : p[0], O = u.cache;
            if (O.has(I))
              return O.get(I);
            var x = n.apply(this, p);
            return u.cache = O.set(I, x) || O, x;
          };
          return u.cache = new (Zo.Cache || Wr)(), u;
        }
        Zo.Cache = Wr;
        function Yo(n) {
          if (typeof n != "function")
            throw new _r(c);
          return function() {
            var o = arguments;
            switch (o.length) {
              case 0:
                return !n.call(this);
              case 1:
                return !n.call(this, o[0]);
              case 2:
                return !n.call(this, o[0], o[1]);
              case 3:
                return !n.call(this, o[0], o[1], o[2]);
            }
            return !n.apply(this, o);
          };
        }
        function cS(n) {
          return jf(2, n);
        }
        var uS = ZE(function(n, o) {
          o = o.length == 1 && Ce(o[0]) ? ut(o[0], sr(ye())) : ut(xt(o, 1), sr(ye()));
          var u = o.length;
          return Re(function(p) {
            for (var I = -1, O = Wt(p.length, u); ++I < O; )
              p[I] = o[I].call(this, p[I]);
            return ir(n, this, p);
          });
        }), Rc = Re(function(n, o) {
          var u = ln(o, ni(Rc));
          return Br(n, A, r, o, u);
        }), Gf = Re(function(n, o) {
          var u = ln(o, ni(Gf));
          return Br(n, R, r, o, u);
        }), lS = Hr(function(n, o) {
          return Br(n, Y, r, r, r, o);
        });
        function dS(n, o) {
          if (typeof n != "function")
            throw new _r(c);
          return o = o === r ? o : Te(o), Re(n, o);
        }
        function fS(n, o) {
          if (typeof n != "function")
            throw new _r(c);
          return o = o == null ? 0 : St(Te(o), 0), Re(function(u) {
            var p = u[o], I = mn(u, 0, o);
            return p && un(I, p), ir(n, this, I);
          });
        }
        function hS(n, o, u) {
          var p = !0, I = !0;
          if (typeof n != "function")
            throw new _r(c);
          return ht(u) && (p = "leading" in u ? !!u.leading : p, I = "trailing" in u ? !!u.trailing : I), Vf(n, o, {
            leading: p,
            maxWait: o,
            trailing: I
          });
        }
        function pS(n) {
          return zf(n, 1);
        }
        function mS(n, o) {
          return Rc(pc(o), n);
        }
        function gS() {
          if (!arguments.length)
            return [];
          var n = arguments[0];
          return Ce(n) ? n : [n];
        }
        function _S(n) {
          return yr(n, C);
        }
        function vS(n, o) {
          return o = typeof o == "function" ? o : r, yr(n, C, o);
        }
        function yS(n) {
          return yr(n, g | C);
        }
        function wS(n, o) {
          return o = typeof o == "function" ? o : r, yr(n, g | C, o);
        }
        function ES(n, o) {
          return o == null || Nd(n, o, At(o));
        }
        function Rr(n, o) {
          return n === o || n !== n && o !== o;
        }
        var IS = jo(rc), bS = jo(function(n, o) {
          return n >= o;
        }), $n = Ud(/* @__PURE__ */ (function() {
          return arguments;
        })()) ? Ud : function(n) {
          return _t(n) && ze.call(n, "callee") && !Cd.call(n, "callee");
        }, Ce = W.isArray, SS = sd ? sr(sd) : xE;
        function Qt(n) {
          return n != null && Jo(n.length) && !Gr(n);
        }
        function yt(n) {
          return _t(n) && Qt(n);
        }
        function CS(n) {
          return n === !0 || n === !1 || _t(n) && Vt(n) == Ne;
        }
        var gn = Uw || jc, PS = ad ? sr(ad) : NE;
        function TS(n) {
          return _t(n) && n.nodeType === 1 && !Fi(n);
        }
        function AS(n) {
          if (n == null)
            return !0;
          if (Qt(n) && (Ce(n) || typeof n == "string" || typeof n.splice == "function" || gn(n) || ii(n) || $n(n)))
            return !n.length;
          var o = Bt(n);
          if (o == ue || o == Pt)
            return !n.size;
          if (Mi(n))
            return !oc(n).length;
          for (var u in n)
            if (ze.call(n, u))
              return !1;
          return !0;
        }
        function OS(n, o) {
          return Ni(n, o);
        }
        function RS(n, o, u) {
          u = typeof u == "function" ? u : r;
          var p = u ? u(n, o) : r;
          return p === r ? Ni(n, o, r, u) : !!p;
        }
        function Dc(n) {
          if (!_t(n))
            return !1;
          var o = Vt(n);
          return o == j || o == F || typeof n.message == "string" && typeof n.name == "string" && !Fi(n);
        }
        function DS(n) {
          return typeof n == "number" && Td(n);
        }
        function Gr(n) {
          if (!ht(n))
            return !1;
          var o = Vt(n);
          return o == X || o == ne || o == me || o == jt;
        }
        function Kf(n) {
          return typeof n == "number" && n == Te(n);
        }
        function Jo(n) {
          return typeof n == "number" && n > -1 && n % 1 == 0 && n <= ct;
        }
        function ht(n) {
          var o = typeof n;
          return n != null && (o == "object" || o == "function");
        }
        function _t(n) {
          return n != null && typeof n == "object";
        }
        var Zf = cd ? sr(cd) : $E;
        function xS(n, o) {
          return n === o || ic(n, o, Ec(o));
        }
        function NS(n, o, u) {
          return u = typeof u == "function" ? u : r, ic(n, o, Ec(o), u);
        }
        function kS(n) {
          return Yf(n) && n != +n;
        }
        function $S(n) {
          if (vI(n))
            throw new Ie(a);
          return qd(n);
        }
        function MS(n) {
          return n === null;
        }
        function LS(n) {
          return n == null;
        }
        function Yf(n) {
          return typeof n == "number" || _t(n) && Vt(n) == be;
        }
        function Fi(n) {
          if (!_t(n) || Vt(n) != vt)
            return !1;
          var o = So(n);
          if (o === null)
            return !0;
          var u = ze.call(o, "constructor") && o.constructor;
          return typeof u == "function" && u instanceof u && wo.call(u) == Nw;
        }
        var xc = ud ? sr(ud) : ME;
        function FS(n) {
          return Kf(n) && n >= -ct && n <= ct;
        }
        var Jf = ld ? sr(ld) : LE;
        function Xo(n) {
          return typeof n == "string" || !Ce(n) && _t(n) && Vt(n) == Tt;
        }
        function cr(n) {
          return typeof n == "symbol" || _t(n) && Vt(n) == sn;
        }
        var ii = dd ? sr(dd) : FE;
        function US(n) {
          return n === r;
        }
        function qS(n) {
          return _t(n) && Bt(n) == Pr;
        }
        function zS(n) {
          return _t(n) && Vt(n) == Ii;
        }
        var jS = jo(sc), WS = jo(function(n, o) {
          return n <= o;
        });
        function Xf(n) {
          if (!n)
            return [];
          if (Qt(n))
            return Xo(n) ? Tr(n) : Xt(n);
          if (Ci && n[Ci])
            return Ew(n[Ci]());
          var o = Bt(n), u = o == ue ? Ga : o == Pt ? _o : oi;
          return u(n);
        }
        function Kr(n) {
          if (!n)
            return n === 0 ? n : 0;
          if (n = Ir(n), n === Pe || n === -Pe) {
            var o = n < 0 ? -1 : 1;
            return o * te;
          }
          return n === n ? n : 0;
        }
        function Te(n) {
          var o = Kr(n), u = o % 1;
          return o === o ? u ? o - u : o : 0;
        }
        function Qf(n) {
          return n ? Dn(Te(n), 0, G) : 0;
        }
        function Ir(n) {
          if (typeof n == "number")
            return n;
          if (cr(n))
            return q;
          if (ht(n)) {
            var o = typeof n.valueOf == "function" ? n.valueOf() : n;
            n = ht(o) ? o + "" : o;
          }
          if (typeof n != "string")
            return n === 0 ? n : +n;
          n = _d(n);
          var u = Sy.test(n);
          return u || Py.test(n) ? iw(n.slice(2), u ? 2 : 8) : by.test(n) ? q : +n;
        }
        function eh(n) {
          return Fr(n, er(n));
        }
        function BS(n) {
          return n ? Dn(Te(n), -ct, ct) : n === 0 ? n : 0;
        }
        function je(n) {
          return n == null ? "" : ar(n);
        }
        var HS = ti(function(n, o) {
          if (Mi(o) || Qt(o)) {
            Fr(o, At(o), n);
            return;
          }
          for (var u in o)
            ze.call(o, u) && Ri(n, u, o[u]);
        }), th = ti(function(n, o) {
          Fr(o, er(o), n);
        }), rh = ti(function(n, o, u, p) {
          Fr(o, er(o), n, p);
        }), Nc = ti(function(n, o, u, p) {
          Fr(o, At(o), n, p);
        }), VS = Hr(Qa);
        function GS(n, o) {
          var u = ei(n);
          return o == null ? u : xd(u, o);
        }
        var KS = Re(function(n, o) {
          n = He(n);
          var u = -1, p = o.length, I = p > 2 ? o[2] : r;
          for (I && Gt(o[0], o[1], I) && (p = 1); ++u < p; )
            for (var O = o[u], x = er(O), k = -1, L = x.length; ++k < L; ) {
              var Z = x[k], J = n[Z];
              (J === r || Rr(J, Jn[Z]) && !ze.call(n, Z)) && (n[Z] = O[Z]);
            }
          return n;
        }), ZS = Re(function(n) {
          return n.push(r, vf), ir(nh, r, n);
        });
        function YS(n, o) {
          return hd(n, ye(o, 3), Lr);
        }
        function JS(n, o) {
          return hd(n, ye(o, 3), tc);
        }
        function XS(n, o) {
          return n == null ? n : ec(n, ye(o, 3), er);
        }
        function QS(n, o) {
          return n == null ? n : Ld(n, ye(o, 3), er);
        }
        function e0(n, o) {
          return n && Lr(n, ye(o, 3));
        }
        function t0(n, o) {
          return n && tc(n, ye(o, 3));
        }
        function r0(n) {
          return n == null ? [] : ko(n, At(n));
        }
        function n0(n) {
          return n == null ? [] : ko(n, er(n));
        }
        function kc(n, o, u) {
          var p = n == null ? r : xn(n, o);
          return p === r ? u : p;
        }
        function i0(n, o) {
          return n != null && Ef(n, o, AE);
        }
        function $c(n, o) {
          return n != null && Ef(n, o, OE);
        }
        var o0 = hf(function(n, o, u) {
          o != null && typeof o.toString != "function" && (o = Eo.call(o)), n[o] = u;
        }, Lc(tr)), s0 = hf(function(n, o, u) {
          o != null && typeof o.toString != "function" && (o = Eo.call(o)), ze.call(n, o) ? n[o].push(u) : n[o] = [u];
        }, ye), a0 = Re(xi);
        function At(n) {
          return Qt(n) ? Rd(n) : oc(n);
        }
        function er(n) {
          return Qt(n) ? Rd(n, !0) : UE(n);
        }
        function c0(n, o) {
          var u = {};
          return o = ye(o, 3), Lr(n, function(p, I, O) {
            Mr(u, o(p, I, O), p);
          }), u;
        }
        function u0(n, o) {
          var u = {};
          return o = ye(o, 3), Lr(n, function(p, I, O) {
            Mr(u, I, o(p, I, O));
          }), u;
        }
        var l0 = ti(function(n, o, u) {
          $o(n, o, u);
        }), nh = ti(function(n, o, u, p) {
          $o(n, o, u, p);
        }), d0 = Hr(function(n, o) {
          var u = {};
          if (n == null)
            return u;
          var p = !1;
          o = ut(o, function(O) {
            return O = pn(O, n), p || (p = O.length > 1), O;
          }), Fr(n, yc(n), u), p && (u = yr(u, g | v | C, sI));
          for (var I = o.length; I--; )
            dc(u, o[I]);
          return u;
        });
        function f0(n, o) {
          return ih(n, Yo(ye(o)));
        }
        var h0 = Hr(function(n, o) {
          return n == null ? {} : zE(n, o);
        });
        function ih(n, o) {
          if (n == null)
            return {};
          var u = ut(yc(n), function(p) {
            return [p];
          });
          return o = ye(o), Gd(n, u, function(p, I) {
            return o(p, I[0]);
          });
        }
        function p0(n, o, u) {
          o = pn(o, n);
          var p = -1, I = o.length;
          for (I || (I = 1, n = r); ++p < I; ) {
            var O = n == null ? r : n[Or(o[p])];
            O === r && (p = I, O = u), n = Gr(O) ? O.call(n) : O;
          }
          return n;
        }
        function m0(n, o, u) {
          return n == null ? n : ki(n, o, u);
        }
        function g0(n, o, u, p) {
          return p = typeof p == "function" ? p : r, n == null ? n : ki(n, o, u, p);
        }
        var oh = gf(At), sh = gf(er);
        function _0(n, o, u) {
          var p = Ce(n), I = p || gn(n) || ii(n);
          if (o = ye(o, 4), u == null) {
            var O = n && n.constructor;
            I ? u = p ? new O() : [] : ht(n) ? u = Gr(O) ? ei(So(n)) : {} : u = {};
          }
          return (I ? or : Lr)(n, function(x, k, L) {
            return o(u, x, k, L);
          }), u;
        }
        function v0(n, o) {
          return n == null ? !0 : dc(n, o);
        }
        function y0(n, o, u) {
          return n == null ? n : Xd(n, o, pc(u));
        }
        function w0(n, o, u, p) {
          return p = typeof p == "function" ? p : r, n == null ? n : Xd(n, o, pc(u), p);
        }
        function oi(n) {
          return n == null ? [] : Va(n, At(n));
        }
        function E0(n) {
          return n == null ? [] : Va(n, er(n));
        }
        function I0(n, o, u) {
          return u === r && (u = o, o = r), u !== r && (u = Ir(u), u = u === u ? u : 0), o !== r && (o = Ir(o), o = o === o ? o : 0), Dn(Ir(n), o, u);
        }
        function b0(n, o, u) {
          return o = Kr(o), u === r ? (u = o, o = 0) : u = Kr(u), n = Ir(n), RE(n, o, u);
        }
        function S0(n, o, u) {
          if (u && typeof u != "boolean" && Gt(n, o, u) && (o = u = r), u === r && (typeof o == "boolean" ? (u = o, o = r) : typeof n == "boolean" && (u = n, n = r)), n === r && o === r ? (n = 0, o = 1) : (n = Kr(n), o === r ? (o = n, n = 0) : o = Kr(o)), n > o) {
            var p = n;
            n = o, o = p;
          }
          if (u || n % 1 || o % 1) {
            var I = Ad();
            return Wt(n + I * (o - n + nw("1e-" + ((I + "").length - 1))), o);
          }
          return cc(n, o);
        }
        var C0 = ri(function(n, o, u) {
          return o = o.toLowerCase(), n + (u ? ah(o) : o);
        });
        function ah(n) {
          return Mc(je(n).toLowerCase());
        }
        function ch(n) {
          return n = je(n), n && n.replace(Ay, gw).replace(Gy, "");
        }
        function P0(n, o, u) {
          n = je(n), o = ar(o);
          var p = n.length;
          u = u === r ? p : Dn(Te(u), 0, p);
          var I = u;
          return u -= o.length, u >= 0 && n.slice(u, I) == o;
        }
        function T0(n) {
          return n = je(n), n && uy.test(n) ? n.replace(Ml, _w) : n;
        }
        function A0(n) {
          return n = je(n), n && my.test(n) ? n.replace(Ra, "\\$&") : n;
        }
        var O0 = ri(function(n, o, u) {
          return n + (u ? "-" : "") + o.toLowerCase();
        }), R0 = ri(function(n, o, u) {
          return n + (u ? " " : "") + o.toLowerCase();
        }), D0 = lf("toLowerCase");
        function x0(n, o, u) {
          n = je(n), o = Te(o);
          var p = o ? Zn(n) : 0;
          if (!o || p >= o)
            return n;
          var I = (o - p) / 2;
          return zo(Ao(I), u) + n + zo(To(I), u);
        }
        function N0(n, o, u) {
          n = je(n), o = Te(o);
          var p = o ? Zn(n) : 0;
          return o && p < o ? n + zo(o - p, u) : n;
        }
        function k0(n, o, u) {
          n = je(n), o = Te(o);
          var p = o ? Zn(n) : 0;
          return o && p < o ? zo(o - p, u) + n : n;
        }
        function $0(n, o, u) {
          return u || o == null ? o = 0 : o && (o = +o), Ww(je(n).replace(Da, ""), o || 0);
        }
        function M0(n, o, u) {
          return (u ? Gt(n, o, u) : o === r) ? o = 1 : o = Te(o), uc(je(n), o);
        }
        function L0() {
          var n = arguments, o = je(n[0]);
          return n.length < 3 ? o : o.replace(n[1], n[2]);
        }
        var F0 = ri(function(n, o, u) {
          return n + (u ? "_" : "") + o.toLowerCase();
        });
        function U0(n, o, u) {
          return u && typeof u != "number" && Gt(n, o, u) && (o = u = r), u = u === r ? G : u >>> 0, u ? (n = je(n), n && (typeof o == "string" || o != null && !xc(o)) && (o = ar(o), !o && Kn(n)) ? mn(Tr(n), 0, u) : n.split(o, u)) : [];
        }
        var q0 = ri(function(n, o, u) {
          return n + (u ? " " : "") + Mc(o);
        });
        function z0(n, o, u) {
          return n = je(n), u = u == null ? 0 : Dn(Te(u), 0, n.length), o = ar(o), n.slice(u, u + o.length) == o;
        }
        function j0(n, o, u) {
          var p = T.templateSettings;
          u && Gt(n, o, u) && (o = r), n = je(n), o = Nc({}, o, p, _f);
          var I = Nc({}, o.imports, p.imports, _f), O = At(I), x = Va(I, O);
          or(O, function(ve) {
            if (Fl.test(ve))
              throw new Ie(d);
          });
          var k, L, Z = 0, J = o.interpolate || fo, ee = "__p += '", ae = Ka(
            (o.escape || fo).source + "|" + J.source + "|" + (J === Ll ? Iy : fo).source + "|" + (o.evaluate || fo).source + "|$",
            "g"
          ), pe = "//# sourceURL=" + (ze.call(o, "sourceURL") ? (o.sourceURL + "").replace(/\s/g, " ") : "lodash.templateSources[" + ++Xy + "]") + `
`;
          n.replace(ae, function(ve, ke, Me, ur, Kt, lr) {
            return Me || (Me = ur), ee += n.slice(Z, lr).replace(Oy, vw), ke && (k = !0, ee += `' +
__e(` + ke + `) +
'`), Kt && (L = !0, ee += `';
` + Kt + `;
__p += '`), Me && (ee += `' +
((__t = (` + Me + `)) == null ? '' : __t) +
'`), Z = lr + ve.length, ve;
          }), ee += `';
`;
          var we = ze.call(o, "variable") && o.variable;
          if (!we)
            ee = `with (obj) {
` + ee + `
}
`;
          else if (Fl.test(we))
            throw new Ie(l);
          ee = (L ? ee.replace(oy, "") : ee).replace(sy, "$1").replace(ay, "$1;"), ee = "function(" + (we || "obj") + `) {
` + (we ? "" : `obj || (obj = {});
`) + "var __t, __p = ''" + (k ? ", __e = _.escape" : "") + (L ? `, __j = Array.prototype.join;
function print() { __p += __j.call(arguments, '') }
` : `;
`) + ee + `return __p
}`;
          var Oe = lh(function() {
            return Fe(O, pe + "return " + ee).apply(r, x);
          });
          if (Oe.source = ee, Dc(Oe))
            throw Oe;
          return Oe;
        }
        function W0(n) {
          return je(n).toLowerCase();
        }
        function B0(n) {
          return je(n).toUpperCase();
        }
        function H0(n, o, u) {
          if (n = je(n), n && (u || o === r))
            return _d(n);
          if (!n || !(o = ar(o)))
            return n;
          var p = Tr(n), I = Tr(o), O = vd(p, I), x = yd(p, I) + 1;
          return mn(p, O, x).join("");
        }
        function V0(n, o, u) {
          if (n = je(n), n && (u || o === r))
            return n.slice(0, Ed(n) + 1);
          if (!n || !(o = ar(o)))
            return n;
          var p = Tr(n), I = yd(p, Tr(o)) + 1;
          return mn(p, 0, I).join("");
        }
        function G0(n, o, u) {
          if (n = je(n), n && (u || o === r))
            return n.replace(Da, "");
          if (!n || !(o = ar(o)))
            return n;
          var p = Tr(n), I = vd(p, Tr(o));
          return mn(p, I).join("");
        }
        function K0(n, o) {
          var u = K, p = re;
          if (ht(o)) {
            var I = "separator" in o ? o.separator : I;
            u = "length" in o ? Te(o.length) : u, p = "omission" in o ? ar(o.omission) : p;
          }
          n = je(n);
          var O = n.length;
          if (Kn(n)) {
            var x = Tr(n);
            O = x.length;
          }
          if (u >= O)
            return n;
          var k = u - Zn(p);
          if (k < 1)
            return p;
          var L = x ? mn(x, 0, k).join("") : n.slice(0, k);
          if (I === r)
            return L + p;
          if (x && (k += L.length - k), xc(I)) {
            if (n.slice(k).search(I)) {
              var Z, J = L;
              for (I.global || (I = Ka(I.source, je(Ul.exec(I)) + "g")), I.lastIndex = 0; Z = I.exec(J); )
                var ee = Z.index;
              L = L.slice(0, ee === r ? k : ee);
            }
          } else if (n.indexOf(ar(I), k) != k) {
            var ae = L.lastIndexOf(I);
            ae > -1 && (L = L.slice(0, ae));
          }
          return L + p;
        }
        function Z0(n) {
          return n = je(n), n && cy.test(n) ? n.replace($l, Cw) : n;
        }
        var Y0 = ri(function(n, o, u) {
          return n + (u ? " " : "") + o.toUpperCase();
        }), Mc = lf("toUpperCase");
        function uh(n, o, u) {
          return n = je(n), o = u ? r : o, o === r ? ww(n) ? Aw(n) : dw(n) : n.match(o) || [];
        }
        var lh = Re(function(n, o) {
          try {
            return ir(n, r, o);
          } catch (u) {
            return Dc(u) ? u : new Ie(u);
          }
        }), J0 = Hr(function(n, o) {
          return or(o, function(u) {
            u = Or(u), Mr(n, u, Oc(n[u], n));
          }), n;
        });
        function X0(n) {
          var o = n == null ? 0 : n.length, u = ye();
          return n = o ? ut(n, function(p) {
            if (typeof p[1] != "function")
              throw new _r(c);
            return [u(p[0]), p[1]];
          }) : [], Re(function(p) {
            for (var I = -1; ++I < o; ) {
              var O = n[I];
              if (ir(O[0], this, p))
                return ir(O[1], this, p);
            }
          });
        }
        function Q0(n) {
          return CE(yr(n, g));
        }
        function Lc(n) {
          return function() {
            return n;
          };
        }
        function eC(n, o) {
          return n == null || n !== n ? o : n;
        }
        var tC = ff(), rC = ff(!0);
        function tr(n) {
          return n;
        }
        function Fc(n) {
          return zd(typeof n == "function" ? n : yr(n, g));
        }
        function nC(n) {
          return Wd(yr(n, g));
        }
        function iC(n, o) {
          return Bd(n, yr(o, g));
        }
        var oC = Re(function(n, o) {
          return function(u) {
            return xi(u, n, o);
          };
        }), sC = Re(function(n, o) {
          return function(u) {
            return xi(n, u, o);
          };
        });
        function Uc(n, o, u) {
          var p = At(o), I = ko(o, p);
          u == null && !(ht(o) && (I.length || !p.length)) && (u = o, o = n, n = this, I = ko(o, At(o)));
          var O = !(ht(u) && "chain" in u) || !!u.chain, x = Gr(n);
          return or(I, function(k) {
            var L = o[k];
            n[k] = L, x && (n.prototype[k] = function() {
              var Z = this.__chain__;
              if (O || Z) {
                var J = n(this.__wrapped__), ee = J.__actions__ = Xt(this.__actions__);
                return ee.push({ func: L, args: arguments, thisArg: n }), J.__chain__ = Z, J;
              }
              return L.apply(n, un([this.value()], arguments));
            });
          }), n;
        }
        function aC() {
          return Dt._ === this && (Dt._ = kw), this;
        }
        function qc() {
        }
        function cC(n) {
          return n = Te(n), Re(function(o) {
            return Hd(o, n);
          });
        }
        var uC = gc(ut), lC = gc(fd), dC = gc(za);
        function dh(n) {
          return bc(n) ? ja(Or(n)) : jE(n);
        }
        function fC(n) {
          return function(o) {
            return n == null ? r : xn(n, o);
          };
        }
        var hC = pf(), pC = pf(!0);
        function zc() {
          return [];
        }
        function jc() {
          return !1;
        }
        function mC() {
          return {};
        }
        function gC() {
          return "";
        }
        function _C() {
          return !0;
        }
        function vC(n, o) {
          if (n = Te(n), n < 1 || n > ct)
            return [];
          var u = G, p = Wt(n, G);
          o = ye(o), n -= G;
          for (var I = Ha(p, o); ++u < n; )
            o(u);
          return I;
        }
        function yC(n) {
          return Ce(n) ? ut(n, Or) : cr(n) ? [n] : Xt(Rf(je(n)));
        }
        function wC(n) {
          var o = ++xw;
          return je(n) + o;
        }
        var EC = qo(function(n, o) {
          return n + o;
        }, 0), IC = _c("ceil"), bC = qo(function(n, o) {
          return n / o;
        }, 1), SC = _c("floor");
        function CC(n) {
          return n && n.length ? No(n, tr, rc) : r;
        }
        function PC(n, o) {
          return n && n.length ? No(n, ye(o, 2), rc) : r;
        }
        function TC(n) {
          return md(n, tr);
        }
        function AC(n, o) {
          return md(n, ye(o, 2));
        }
        function OC(n) {
          return n && n.length ? No(n, tr, sc) : r;
        }
        function RC(n, o) {
          return n && n.length ? No(n, ye(o, 2), sc) : r;
        }
        var DC = qo(function(n, o) {
          return n * o;
        }, 1), xC = _c("round"), NC = qo(function(n, o) {
          return n - o;
        }, 0);
        function kC(n) {
          return n && n.length ? Ba(n, tr) : 0;
        }
        function $C(n, o) {
          return n && n.length ? Ba(n, ye(o, 2)) : 0;
        }
        return T.after = iS, T.ary = zf, T.assign = HS, T.assignIn = th, T.assignInWith = rh, T.assignWith = Nc, T.at = VS, T.before = jf, T.bind = Oc, T.bindAll = J0, T.bindKey = Wf, T.castArray = gS, T.chain = Ff, T.chunk = CI, T.compact = PI, T.concat = TI, T.cond = X0, T.conforms = Q0, T.constant = Lc, T.countBy = $b, T.create = GS, T.curry = Bf, T.curryRight = Hf, T.debounce = Vf, T.defaults = KS, T.defaultsDeep = ZS, T.defer = oS, T.delay = sS, T.difference = AI, T.differenceBy = OI, T.differenceWith = RI, T.drop = DI, T.dropRight = xI, T.dropRightWhile = NI, T.dropWhile = kI, T.fill = $I, T.filter = Lb, T.flatMap = qb, T.flatMapDeep = zb, T.flatMapDepth = jb, T.flatten = kf, T.flattenDeep = MI, T.flattenDepth = LI, T.flip = aS, T.flow = tC, T.flowRight = rC, T.fromPairs = FI, T.functions = r0, T.functionsIn = n0, T.groupBy = Wb, T.initial = qI, T.intersection = zI, T.intersectionBy = jI, T.intersectionWith = WI, T.invert = o0, T.invertBy = s0, T.invokeMap = Hb, T.iteratee = Fc, T.keyBy = Vb, T.keys = At, T.keysIn = er, T.map = Go, T.mapKeys = c0, T.mapValues = u0, T.matches = nC, T.matchesProperty = iC, T.memoize = Zo, T.merge = l0, T.mergeWith = nh, T.method = oC, T.methodOf = sC, T.mixin = Uc, T.negate = Yo, T.nthArg = cC, T.omit = d0, T.omitBy = f0, T.once = cS, T.orderBy = Gb, T.over = uC, T.overArgs = uS, T.overEvery = lC, T.overSome = dC, T.partial = Rc, T.partialRight = Gf, T.partition = Kb, T.pick = h0, T.pickBy = ih, T.property = dh, T.propertyOf = fC, T.pull = GI, T.pullAll = Mf, T.pullAllBy = KI, T.pullAllWith = ZI, T.pullAt = YI, T.range = hC, T.rangeRight = pC, T.rearg = lS, T.reject = Jb, T.remove = JI, T.rest = dS, T.reverse = Tc, T.sampleSize = Qb, T.set = m0, T.setWith = g0, T.shuffle = eS, T.slice = XI, T.sortBy = nS, T.sortedUniq = ob, T.sortedUniqBy = sb, T.split = U0, T.spread = fS, T.tail = ab, T.take = cb, T.takeRight = ub, T.takeRightWhile = lb, T.takeWhile = db, T.tap = Pb, T.throttle = hS, T.thru = Vo, T.toArray = Xf, T.toPairs = oh, T.toPairsIn = sh, T.toPath = yC, T.toPlainObject = eh, T.transform = _0, T.unary = pS, T.union = fb, T.unionBy = hb, T.unionWith = pb, T.uniq = mb, T.uniqBy = gb, T.uniqWith = _b, T.unset = v0, T.unzip = Ac, T.unzipWith = Lf, T.update = y0, T.updateWith = w0, T.values = oi, T.valuesIn = E0, T.without = vb, T.words = uh, T.wrap = mS, T.xor = yb, T.xorBy = wb, T.xorWith = Eb, T.zip = Ib, T.zipObject = bb, T.zipObjectDeep = Sb, T.zipWith = Cb, T.entries = oh, T.entriesIn = sh, T.extend = th, T.extendWith = rh, Uc(T, T), T.add = EC, T.attempt = lh, T.camelCase = C0, T.capitalize = ah, T.ceil = IC, T.clamp = I0, T.clone = _S, T.cloneDeep = yS, T.cloneDeepWith = wS, T.cloneWith = vS, T.conformsTo = ES, T.deburr = ch, T.defaultTo = eC, T.divide = bC, T.endsWith = P0, T.eq = Rr, T.escape = T0, T.escapeRegExp = A0, T.every = Mb, T.find = Fb, T.findIndex = xf, T.findKey = YS, T.findLast = Ub, T.findLastIndex = Nf, T.findLastKey = JS, T.floor = SC, T.forEach = Uf, T.forEachRight = qf, T.forIn = XS, T.forInRight = QS, T.forOwn = e0, T.forOwnRight = t0, T.get = kc, T.gt = IS, T.gte = bS, T.has = i0, T.hasIn = $c, T.head = $f, T.identity = tr, T.includes = Bb, T.indexOf = UI, T.inRange = b0, T.invoke = a0, T.isArguments = $n, T.isArray = Ce, T.isArrayBuffer = SS, T.isArrayLike = Qt, T.isArrayLikeObject = yt, T.isBoolean = CS, T.isBuffer = gn, T.isDate = PS, T.isElement = TS, T.isEmpty = AS, T.isEqual = OS, T.isEqualWith = RS, T.isError = Dc, T.isFinite = DS, T.isFunction = Gr, T.isInteger = Kf, T.isLength = Jo, T.isMap = Zf, T.isMatch = xS, T.isMatchWith = NS, T.isNaN = kS, T.isNative = $S, T.isNil = LS, T.isNull = MS, T.isNumber = Yf, T.isObject = ht, T.isObjectLike = _t, T.isPlainObject = Fi, T.isRegExp = xc, T.isSafeInteger = FS, T.isSet = Jf, T.isString = Xo, T.isSymbol = cr, T.isTypedArray = ii, T.isUndefined = US, T.isWeakMap = qS, T.isWeakSet = zS, T.join = BI, T.kebabCase = O0, T.last = Er, T.lastIndexOf = HI, T.lowerCase = R0, T.lowerFirst = D0, T.lt = jS, T.lte = WS, T.max = CC, T.maxBy = PC, T.mean = TC, T.meanBy = AC, T.min = OC, T.minBy = RC, T.stubArray = zc, T.stubFalse = jc, T.stubObject = mC, T.stubString = gC, T.stubTrue = _C, T.multiply = DC, T.nth = VI, T.noConflict = aC, T.noop = qc, T.now = Ko, T.pad = x0, T.padEnd = N0, T.padStart = k0, T.parseInt = $0, T.random = S0, T.reduce = Zb, T.reduceRight = Yb, T.repeat = M0, T.replace = L0, T.result = p0, T.round = xC, T.runInContext = M, T.sample = Xb, T.size = tS, T.snakeCase = F0, T.some = rS, T.sortedIndex = QI, T.sortedIndexBy = eb, T.sortedIndexOf = tb, T.sortedLastIndex = rb, T.sortedLastIndexBy = nb, T.sortedLastIndexOf = ib, T.startCase = q0, T.startsWith = z0, T.subtract = NC, T.sum = kC, T.sumBy = $C, T.template = j0, T.times = vC, T.toFinite = Kr, T.toInteger = Te, T.toLength = Qf, T.toLower = W0, T.toNumber = Ir, T.toSafeInteger = BS, T.toString = je, T.toUpper = B0, T.trim = H0, T.trimEnd = V0, T.trimStart = G0, T.truncate = K0, T.unescape = Z0, T.uniqueId = wC, T.upperCase = Y0, T.upperFirst = Mc, T.each = Uf, T.eachRight = qf, T.first = $f, Uc(T, (function() {
          var n = {};
          return Lr(T, function(o, u) {
            ze.call(T.prototype, u) || (n[u] = o);
          }), n;
        })(), { chain: !1 }), T.VERSION = i, or(["bind", "bindKey", "curry", "curryRight", "partial", "partialRight"], function(n) {
          T[n].placeholder = T;
        }), or(["drop", "take"], function(n, o) {
          $e.prototype[n] = function(u) {
            u = u === r ? 1 : St(Te(u), 0);
            var p = this.__filtered__ && !o ? new $e(this) : this.clone();
            return p.__filtered__ ? p.__takeCount__ = Wt(u, p.__takeCount__) : p.__views__.push({
              size: Wt(u, G),
              type: n + (p.__dir__ < 0 ? "Right" : "")
            }), p;
          }, $e.prototype[n + "Right"] = function(u) {
            return this.reverse()[n](u).reverse();
          };
        }), or(["filter", "map", "takeWhile"], function(n, o) {
          var u = o + 1, p = u == _e || u == Ge;
          $e.prototype[n] = function(I) {
            var O = this.clone();
            return O.__iteratees__.push({
              iteratee: ye(I, 3),
              type: u
            }), O.__filtered__ = O.__filtered__ || p, O;
          };
        }), or(["head", "last"], function(n, o) {
          var u = "take" + (o ? "Right" : "");
          $e.prototype[n] = function() {
            return this[u](1).value()[0];
          };
        }), or(["initial", "tail"], function(n, o) {
          var u = "drop" + (o ? "" : "Right");
          $e.prototype[n] = function() {
            return this.__filtered__ ? new $e(this) : this[u](1);
          };
        }), $e.prototype.compact = function() {
          return this.filter(tr);
        }, $e.prototype.find = function(n) {
          return this.filter(n).head();
        }, $e.prototype.findLast = function(n) {
          return this.reverse().find(n);
        }, $e.prototype.invokeMap = Re(function(n, o) {
          return typeof n == "function" ? new $e(this) : this.map(function(u) {
            return xi(u, n, o);
          });
        }), $e.prototype.reject = function(n) {
          return this.filter(Yo(ye(n)));
        }, $e.prototype.slice = function(n, o) {
          n = Te(n);
          var u = this;
          return u.__filtered__ && (n > 0 || o < 0) ? new $e(u) : (n < 0 ? u = u.takeRight(-n) : n && (u = u.drop(n)), o !== r && (o = Te(o), u = o < 0 ? u.dropRight(-o) : u.take(o - n)), u);
        }, $e.prototype.takeRightWhile = function(n) {
          return this.reverse().takeWhile(n).reverse();
        }, $e.prototype.toArray = function() {
          return this.take(G);
        }, Lr($e.prototype, function(n, o) {
          var u = /^(?:filter|find|map|reject)|While$/.test(o), p = /^(?:head|last)$/.test(o), I = T[p ? "take" + (o == "last" ? "Right" : "") : o], O = p || /^find/.test(o);
          I && (T.prototype[o] = function() {
            var x = this.__wrapped__, k = p ? [1] : arguments, L = x instanceof $e, Z = k[0], J = L || Ce(x), ee = function(ke) {
              var Me = I.apply(T, un([ke], k));
              return p && ae ? Me[0] : Me;
            };
            J && u && typeof Z == "function" && Z.length != 1 && (L = J = !1);
            var ae = this.__chain__, pe = !!this.__actions__.length, we = O && !ae, Oe = L && !pe;
            if (!O && J) {
              x = Oe ? x : new $e(this);
              var ve = n.apply(x, k);
              return ve.__actions__.push({ func: Vo, args: [ee], thisArg: r }), new vr(ve, ae);
            }
            return we && Oe ? n.apply(this, k) : (ve = this.thru(ee), we ? p ? ve.value()[0] : ve.value() : ve);
          });
        }), or(["pop", "push", "shift", "sort", "splice", "unshift"], function(n) {
          var o = vo[n], u = /^(?:push|sort|unshift)$/.test(n) ? "tap" : "thru", p = /^(?:pop|shift)$/.test(n);
          T.prototype[n] = function() {
            var I = arguments;
            if (p && !this.__chain__) {
              var O = this.value();
              return o.apply(Ce(O) ? O : [], I);
            }
            return this[u](function(x) {
              return o.apply(Ce(x) ? x : [], I);
            });
          };
        }), Lr($e.prototype, function(n, o) {
          var u = T[o];
          if (u) {
            var p = u.name + "";
            ze.call(Qn, p) || (Qn[p] = []), Qn[p].push({ name: o, func: u });
          }
        }), Qn[Uo(r, f).name] = [{
          name: "wrapper",
          func: r
        }], $e.prototype.clone = Yw, $e.prototype.reverse = Jw, $e.prototype.value = Xw, T.prototype.at = Tb, T.prototype.chain = Ab, T.prototype.commit = Ob, T.prototype.next = Rb, T.prototype.plant = xb, T.prototype.reverse = Nb, T.prototype.toJSON = T.prototype.valueOf = T.prototype.value = kb, T.prototype.first = T.prototype.head, Ci && (T.prototype[Ci] = Db), T;
      }), Yn = Ow();
      Tn ? ((Tn.exports = Yn)._ = Yn, La._ = Yn) : Dt._ = Yn;
    }).call(zN);
  })(Zi, Zi.exports)), Zi.exports;
}
var li = jN();
const $t = [];
for (let e = 0; e < 256; ++e)
  $t.push((e + 256).toString(16).slice(1));
function WN(e, t = 0) {
  return ($t[e[t + 0]] + $t[e[t + 1]] + $t[e[t + 2]] + $t[e[t + 3]] + "-" + $t[e[t + 4]] + $t[e[t + 5]] + "-" + $t[e[t + 6]] + $t[e[t + 7]] + "-" + $t[e[t + 8]] + $t[e[t + 9]] + "-" + $t[e[t + 10]] + $t[e[t + 11]] + $t[e[t + 12]] + $t[e[t + 13]] + $t[e[t + 14]] + $t[e[t + 15]]).toLowerCase();
}
const BN = new Uint8Array(16);
function HN() {
  return crypto.getRandomValues(BN);
}
function VN(e, t, r) {
  return crypto.randomUUID ? crypto.randomUUID() : GN(e);
}
function GN(e, t, r) {
  e = e || {};
  const i = e.random ?? e.rng?.() ?? HN();
  if (i.length < 16)
    throw new Error("Random bytes length must be >= 16");
  return i[6] = i[6] & 15 | 64, i[8] = i[8] & 63 | 128, WN(i);
}
function KN(e = globalThis) {
  try {
    return new URLSearchParams(e.location?.search ?? "").get("debug") === "true";
  } catch {
    return !1;
  }
}
const co = KN(), rn = {
  tag: "background:#6366f1;color:#fff;padding:2px 6px;border-radius:3px;font-weight:bold",
  info: "color:#6366f1;font-weight:bold",
  req: "background:#f59e0b;color:#000;padding:2px 6px;border-radius:3px;font-weight:bold",
  res: "background:#10b981;color:#000;padding:2px 6px;border-radius:3px;font-weight:bold",
  err: "background:#ef4444;color:#fff;padding:2px 6px;border-radius:3px;font-weight:bold",
  dim: "color:#9ca3af"
};
function rr(e, ...t) {
  co && console.log(`%c WebMCP %c ${e}`, rn.tag, rn.info, ...t);
}
function ZN(e, t) {
  co && (console.groupCollapsed(`%c ▶ ${e} %c request`, rn.req, rn.dim), console.log(t), console.groupEnd());
}
function YN(e, t) {
  if (!co) return;
  const r = JN(t, "Failed to call Wix API");
  console.groupCollapsed(
    `%c ◀ ${e} %c response`,
    r ? rn.err : rn.res,
    rn.dim
  ), XN(t), console.groupEnd();
}
function JN(e, t) {
  return !e || typeof e != "object" || !("content" in e) ? !1 : (e.content ?? []).some(
    (i) => i.type === "text" && typeof i.text == "string" && i.text.includes(t)
  );
}
function Ht(e, ...t) {
  co && console.log(`%c WebMCP %c ${e}`, rn.err, rn.dim, ...t);
}
function XN(e) {
  if (co) {
    if (e && typeof e == "object" && "content" in e) {
      const t = e;
      for (const r of t.content ?? [])
        if (r.type === "text" && typeof r.text == "string") {
          try {
            console.log(JSON.parse(r.text));
          } catch {
            console.log(r.text);
          }
          return;
        }
    }
    console.log(e);
  }
}
const b_ = /\[(\.\.\.)?([^\]]+)\]/g;
function QN(e) {
  return [...e.matchAll(b_)].map((t) => t[2]);
}
function ek(e, t = {}) {
  const r = /* @__PURE__ */ new Set(), i = e.replace(b_, (a, c, l) => {
    const d = t[l];
    if (d === void 0 || d === "")
      throw new Error(`Missing value for [${c ?? ""}${l}] in ${e}`);
    return r.add(l), c ? d.split("/").map(encodeURIComponent).join("/") : encodeURIComponent(d);
  }), s = Object.keys(t).filter((a) => !r.has(a));
  if (s.length)
    throw new Error(`Unknown params for ${e}: ${s.join(", ")}`);
  return i;
}
const tk = (e) => e.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
function rk(e) {
  const t = e.split(/(\[(?:\.\.\.)?[^\]]+\])/).map((r) => r.startsWith("[") ? r.startsWith("[...") ? ".+" : "[^/]+" : tk(r)).join("");
  return new RegExp(`^${t}$`);
}
function nk(e, t) {
  const r = e.split(/[?#]/)[0];
  return t.some(
    (i) => i.path === r || i.acceptsSubpath && r.startsWith(`${i.path}/`) || rk(i.path).test(r)
  );
}
function ik(e) {
  const t = e.split(".");
  return (t.length > 1 ? t.slice(1) : t).join(" ").toLowerCase().replace(/_/g, " ");
}
function ok(e, t = 40) {
  const r = e.slice(0, t), i = r.map((s) => {
    const a = s.title ? `${s.path}  (${s.title})` : s.path, c = QN(s.path);
    if (!c.length) return `- ${a}`;
    const l = c.map((d) => {
      const m = s.identifiers?.[d];
      return m ? `${d} = ${ik(m)} (${m})` : d;
    });
    return `- ${a}  →  ${l.join("; ")}`;
  });
  return e.length > r.length && i.push(`- …and ${e.length - r.length} more; call GetSitePages for the full list.`), i.join(`
`);
}
const Gs = {
  type: "object",
  properties: {},
  required: []
};
async function Wn(e, t, r) {
  try {
    const i = await r() ?? {};
    return rr(e), { success: !0, ...i };
  } catch (i) {
    return Ht(t, i), {
      success: !1,
      error: i instanceof Error ? i.message : "Unknown error"
    };
  }
}
function sk(e) {
  const { ecom: t } = e, r = [];
  if (t.refreshCart) {
    const i = t.refreshCart;
    r.push({
      name: "RefreshCart",
      description: "After adding to cart by using callWixSiteAPI tool with url that includes https://www.wixapis.com/ecom/v1/carts/current/add-to-cart, refresh the cart using this tool",
      inputSchema: Gs,
      execute: () => Wn("Cart refreshed", "Failed to refresh cart", async () => {
        const { cart: s } = await i();
        return s ? { cart: s } : {};
      })
    });
  }
  if (t.openSideCart) {
    const i = t.openSideCart;
    r.push({
      name: "OpenSideCart",
      description: "Opens the side cart panel on the current page. Use this tool to show the cart sidebar to the user. Always use this tool when a user request to view the cart. NEVER open the side cart panel when a user request to add to cart.",
      inputSchema: Gs,
      execute: () => Wn("Side cart opened", "Failed to open side cart", () => i())
    });
  }
  if (t.navigateToCartPage) {
    const i = t.navigateToCartPage;
    r.push({
      name: "NavigateToCartPage",
      description: "Navigates the browser to the site visitor's Cart Page.",
      inputSchema: Gs,
      execute: () => Wn(
        "Navigated to cart page",
        "Failed to navigate to cart page",
        () => i()
      )
    });
  }
  if (t.navigateToCheckoutPage) {
    const i = t.navigateToCheckoutPage;
    r.push({
      name: "NavigateToCheckoutPage",
      description: "Navigates the browser to the checkout page for a given checkout ID. The checkoutId can be obtained by creating a checkout from the current cart using the Wix ecom API.",
      inputSchema: {
        type: "object",
        properties: {
          checkoutId: {
            type: "string",
            description: "The ID of the checkout to navigate to"
          }
        },
        required: ["checkoutId"]
      },
      execute: (s) => Wn(
        "Navigated to checkout page",
        "Failed to navigate to checkout page",
        () => i(s.checkoutId)
      )
    });
  }
  if (t.applyCouponCode) {
    const i = t.applyCouponCode;
    r.push({
      name: "ApplyCouponCode",
      description: "Apply a coupon code to the current cart",
      inputSchema: {
        type: "object",
        properties: {
          couponCode: {
            type: "string",
            description: "The coupon code to apply"
          }
        },
        required: ["couponCode"]
      },
      execute: (s) => Wn(
        "Coupon code applied",
        "Failed to apply coupon code",
        () => i(s.couponCode)
      )
    });
  }
  return r;
}
function ak(e) {
  const t = [], r = e.sitePages, i = !!r?.length;
  if (e.getSitePages) {
    const c = e.getSitePages;
    t.push({
      name: "GetSitePages",
      description: "Returns the COMPLETE list of pages that exist on this site, as route patterns. Only these pages exist; never guess or invent a URL (e.g. /shop, /store, /checkout, /account) - a path not listed here will show a 404. `title` is the page's name in the site menu; match it against what the visitor asks for. Static routes are exact paths (e.g. /cart). Dynamic routes contain [param] placeholders (e.g. /products/[slug]) or a rest placeholder ([...path]); `identifiers` says what fills each placeholder (e.g. slug: STORES.PRODUCT.SLUG means the product's slug from the Stores products API) and `pageIdentifier` names the Wix page type. A route with `acceptsSubpath` also accepts a concrete path below it, e.g. the product page URL returned by the Stores API. Navigate with NavigateToPage, passing the route pattern and a `params` value for every placeholder. If the page the visitor asks for is not in the list, say so instead of navigating.",
      inputSchema: Gs,
      execute: () => Wn("Site pages listed", "Failed to list site pages", async () => ({
        pages: await c()
      }))
    });
  }
  const s = i ? `

Routes on this site (the only pages that exist):
${ok(r)}` : e.getSitePages ? `

Call GetSitePages first for this site's routes (the only pages that exist).` : "", a = async () => i ? r : await e.getSitePages?.().catch(() => {
  });
  return t.push({
    name: "NavigateToPage",
    description: "Navigates the browser to a page on this site. Pass `path` as one of the site's route patterns and, for every [placeholder] in it, a value in `params` (WebMCP substitutes and URL-encodes them). A concrete path that matches a known route is accepted too, such as a product page URL returned by the Stores API. Never guess a path that is not listed; it will show a 404. Never derive a placeholder value from a name or title; take it from the record the relevant API returns." + s,
    inputSchema: {
      type: "object",
      properties: {
        path: {
          type: "string",
          description: "A route from the site's route map, e.g. /cart or /products/[slug]. Placeholders are filled from `params`."
        },
        params: {
          type: "object",
          description: 'One value per [placeholder] in `path`, keyed by placeholder name, e.g. { "slug": "everyday-mug" }. Omit for static routes.'
        }
      },
      required: ["path"]
    },
    execute: async (c) => {
      const l = c.path;
      if (!l)
        return { success: !1, error: "path is required" };
      const d = await a();
      if (d?.length && !nk(l, d))
        return {
          success: !1,
          error: `Unknown route "${l}". Use one of the routes listed by GetSitePages.`
        };
      let m;
      try {
        m = ek(l, c.params ?? {});
      } catch (h) {
        return { success: !1, error: h instanceof Error ? h.message : "Unknown error" };
      }
      return Wn(
        "Navigated to page",
        "Failed to navigate to page",
        () => e.navigateToPage(m)
      );
    }
  }), t;
}
async function rm() {
  return (await Gu()?.getAuth()?.getAuthHeaders?.())?.headers.Authorization;
}
function ck(e) {
  const t = e.replace(/-/g, "+").replace(/_/g, "/"), r = t + "=".repeat((4 - t.length % 4) % 4), i = Uint8Array.from(atob(r), (s) => s.charCodeAt(0));
  return JSON.parse(new TextDecoder().decode(i));
}
function Ol(e) {
  for (const t of e.replace(/^Bearer\s+/i, "").split("."))
    try {
      const r = ck(t), i = typeof r?.data == "string" ? JSON.parse(r.data).instance : r?.instance ?? r;
      if (i?.instanceId)
        return i;
    } catch {
    }
}
function S_(e) {
  if (e)
    return Ol(e)?.aid;
}
function C_(e) {
  if (e)
    return Ol(e)?.metaSiteId;
}
async function uk(e, t = 5e3) {
  if (!e) return;
  let r;
  const i = new Promise((s) => {
    r = setTimeout(() => s(void 0), t);
  });
  try {
    return await Promise.race([
      Promise.resolve(e.getAuthHeaders()).then((a) => a?.headers?.Authorization),
      i
    ]) ?? void 0;
  } catch {
    return;
  } finally {
    r && clearTimeout(r);
  }
}
function lk(e) {
  if (!e) return;
  const t = Ol(e)?.expirationDate;
  if (!t) return;
  const r = new Date(t);
  return Number.isNaN(r.getTime()) ? void 0 : r;
}
function P_(e, t = Date.now()) {
  const r = lk(e);
  if (!r) return "expiry unknown";
  const i = Math.round((r.getTime() - t) / 1e3);
  return i >= 0 ? `expires in ${i}s (${r.toISOString()})` : `expired ${-i}s ago (${r.toISOString()})`;
}
function dk(e) {
  const t = e;
  return !t?.isError || !Array.isArray(t.content) ? !1 : t.content.some(
    (r) => r?.type === "text" && typeof r.text == "string" && /visitor token rejected|HTTP 403|\b403\b/i.test(r.text)
  );
}
function fk(e = globalThis) {
  return e?.viewerModel || e?.thunderboltVersion || typeof e?.__wix_context__?.initWixModules == "function" ? "site" : "headless";
}
const hk = ["onCartChange"];
function pk(e) {
  if (!e || typeof e != "object")
    throw new TypeError("window.wixWebMcp must be an object");
  const t = e;
  for (const r of hk)
    if (t[r] !== void 0 && typeof t[r] != "function")
      throw new TypeError(`window.wixWebMcp.${r} must be a function`);
  return e;
}
function mk(e, t = globalThis) {
  if (t.__wixWebMcpCallbacks)
    return t.__wixWebMcpCallbacks;
  let r = {};
  const i = (c, l) => {
    if (e === "site") {
      rr("window.wixWebMcp ignored: running on a Wix site, nothing to configure");
      return;
    }
    if (c == null) {
      r = {};
      return;
    }
    let d;
    try {
      d = pk(c);
    } catch (m) {
      if (l) throw m;
      Ht("Ignoring invalid window.wixWebMcp assigned before WebMCP loaded", m);
      return;
    }
    r = { ...r, ...d };
  }, s = t.wixWebMcp;
  try {
    Object.defineProperty(t, "wixWebMcp", {
      configurable: !0,
      enumerable: !0,
      get: () => r,
      set: (c) => i(c, !0)
    });
  } catch (c) {
    Ht(
      "Could not intercept window.wixWebMcp; hooks assigned after the WebMCP script loaded will be ignored",
      c
    );
  }
  s !== void 0 && i(s, !1);
  const a = {
    get current() {
      return r;
    }
  };
  return t.__wixWebMcpCallbacks = a, a;
}
const nm = /\/ecom\/v\d+\/carts(?:[/?#]|$)|\/add-to-cart(?:[/?#]|$)/i;
function gk(e, t) {
  return t ? e === "CallWixSiteAPI" ? String(t.method ?? "").toUpperCase() !== "GET" && typeof t.url == "string" && nm.test(t.url) : e === "ExecuteWixAPI" ? t.hasMutations !== !1 && typeof t.code == "string" && nm.test(t.code) : !1 : !1;
}
var uu = {}, ji = {}, Ws = {}, lu = {};
const _k = /* @__PURE__ */ bl(FC);
var qn = {};
const vk = /* @__PURE__ */ bl(UC);
var im;
function yk() {
  return im || (im = 1, (function(e) {
    var t = qn && qn.__createBinding || (Object.create ? (function(y, g, v, C) {
      C === void 0 && (C = v);
      var P = Object.getOwnPropertyDescriptor(g, v);
      (!P || ("get" in P ? !g.__esModule : P.writable || P.configurable)) && (P = { enumerable: !0, get: function() {
        return g[v];
      } }), Object.defineProperty(y, C, P);
    }) : (function(y, g, v, C) {
      C === void 0 && (C = v), y[C] = g[v];
    })), r = qn && qn.__exportStar || function(y, g) {
      for (var v in y) v !== "default" && !Object.prototype.hasOwnProperty.call(g, v) && t(g, y, v);
    };
    Object.defineProperty(e, "__esModule", { value: !0 }), e.resolveContext = s, e.contextualizeHostModule = a, e.getContextualAuth = c, e.contextualizeRESTModule = l, e.contextualizeEventDefinitionModule = d, e.contextualizeSerivcePluginModule = m, e.runWithoutContext = h;
    const i = vk;
    function s() {
      const y = typeof $wixContext < "u" && $wixContext.initWixModules ? $wixContext.initWixModules : typeof globalThis.__wix_context__ < "u" && globalThis.__wix_context__.initWixModules ? globalThis.__wix_context__.initWixModules : void 0;
      if (y)
        return {
          // @ts-expect-error
          initWixModules(C, P) {
            return h(() => y(C, P));
          },
          fetchWithAuth() {
            throw new Error("fetchWithAuth is not available in this context");
          },
          graphql() {
            throw new Error("graphql is not available in this context");
          }
        };
      const g = typeof $wixContext < "u" ? $wixContext.client : typeof i.wixContext.client < "u" ? i.wixContext.client : typeof globalThis.__wix_context__ < "u" ? globalThis.__wix_context__.client : void 0, v = typeof $wixContext < "u" ? $wixContext.elevatedClient : typeof i.wixContext.elevatedClient < "u" ? i.wixContext.elevatedClient : typeof globalThis.__wix_context__ < "u" ? globalThis.__wix_context__.elevatedClient : void 0;
      if (!(!g && !v))
        return {
          initWixModules(C, P) {
            if (P) {
              if (!v)
                throw new Error("An elevated client is required to use elevated modules. Make sure to initialize the Wix context with an elevated client before using elevated SDK modules");
              return h(() => v.use(C));
            }
            if (!g)
              throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
            return h(() => g.use(C));
          },
          fetchWithAuth: (C, P) => {
            if (!g)
              throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
            return g.fetchWithAuth(C, P);
          },
          getAuth() {
            if (!g)
              throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
            return g.auth;
          },
          async graphql(C, P, S) {
            if (!g)
              throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
            return g.graphql(C, P, S);
          }
        };
    }
    function a(y, g) {
      return (...v) => {
        const C = s();
        if (!C)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return C.initWixModules(y)[g].apply(void 0, v);
      };
    }
    function c() {
      const y = s();
      if (!y)
        throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
      return y.getAuth();
    }
    function l(y, g) {
      return ((...v) => {
        const C = s();
        if (!C)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return C.initWixModules(y, !!v[g]?.suppressAuth).apply(void 0, v);
      });
    }
    function d(y) {
      return ((...g) => {
        const v = s();
        if (!v)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return v.initWixModules(y).apply(void 0, g);
      });
    }
    function m(y) {
      return ((...g) => {
        const v = s();
        if (!v)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return v.initWixModules(y).apply(void 0, g);
      });
    }
    r(T_(), e);
    function h(y) {
      const g = globalThis.__wix_context__, v = {
        client: i.wixContext.client,
        elevatedClient: i.wixContext.elevatedClient
      };
      let C;
      globalThis.__wix_context__ = void 0, i.wixContext.client = void 0, i.wixContext.elevatedClient = void 0, typeof $wixContext < "u" && (C = {
        client: $wixContext?.client,
        elevatedClient: $wixContext?.elevatedClient
      }, delete $wixContext.client, delete $wixContext.elevatedClient);
      try {
        return y();
      } finally {
        globalThis.__wix_context__ = g, i.wixContext.client = v.client, i.wixContext.elevatedClient = v.elevatedClient, typeof $wixContext < "u" && ($wixContext.client = C.client, $wixContext.elevatedClient = C.elevatedClient);
      }
    }
  })(qn)), qn;
}
var om;
function T_() {
  return om || (om = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.ServicePluginDefinition = e.EventDefinition = void 0, e.contextualizeHostModuleV2 = i, e.contextualizeRESTModuleV2 = s, e.contextualizeEventDefinitionModuleV2 = a, e.contextualizeSerivcePluginModuleV2 = c;
    const t = _k;
    Object.defineProperty(e, "EventDefinition", { enumerable: !0, get: function() {
      return t.EventDefinition;
    } }), Object.defineProperty(e, "ServicePluginDefinition", { enumerable: !0, get: function() {
      return t.ServicePluginDefinition;
    } });
    const r = yk();
    function i(l, d) {
      return {
        ...l,
        ...Object.fromEntries(d.map((m) => [
          m,
          (...h) => {
            const y = (0, r.resolveContext)();
            if (!y)
              throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
            return y.initWixModules(l)[m].apply(void 0, h);
          }
        ]))
      };
    }
    function s(l, d) {
      return ((...m) => {
        const h = (0, r.resolveContext)();
        return h ? h.initWixModules(l, d).apply(void 0, m) : l.apply(void 0, m);
      });
    }
    function a(l) {
      const d = ((...m) => {
        const h = (0, r.resolveContext)();
        return h ? h.initWixModules(l).apply(void 0, m) : () => {
        };
      });
      return d.__type = l.__type, d.type = l.type, d.isDomainEvent = l.isDomainEvent, d.transformations = l.transformations, d;
    }
    function c(l) {
      const d = ((...m) => {
        const h = (0, r.resolveContext)();
        return h ? h.initWixModules(l).apply(void 0, m) : () => {
        };
      });
      return d.__type = l.__type, d.componentType = l.componentType, d.methods = l.methods, d;
    }
  })(lu)), lu;
}
var sm;
function wk() {
  if (sm) return Ws;
  sm = 1, Object.defineProperty(Ws, "__esModule", { value: !0 }), Ws.createHostModule = t;
  const e = T_();
  function t(r) {
    return (0, e.contextualizeHostModuleV2)({
      __type: "host",
      create: (i) => Object.entries(r).reduce((s, [a, c]) => ({
        ...s,
        [a]: c(i)
      }), {})
    }, Object.keys(r));
  }
  return Ws;
}
var am;
function Ek() {
  if (am) return ji;
  am = 1, Object.defineProperty(ji, "__esModule", { value: !0 }), ji.ecomRuntime = void 0;
  const e = /* @__PURE__ */ wk();
  return ji.ecomRuntime = (0, e.createHostModule)({
    getCustomerSelectedCurrency: ({ channel: t }) => function(...i) {
      return t.invoke({
        namespace: "ecom",
        method: "getCustomerSelectedCurrency",
        args: i
      });
    },
    navigateToCartPage: ({ channel: t }) => function(...i) {
      return t.invoke({
        namespace: "ecom",
        method: "navigateToCartPage",
        args: i
      });
    },
    navigateToCheckoutPage: ({ channel: t }) => function(...i) {
      return t.invoke({
        namespace: "ecom",
        method: "navigateToCheckoutPage",
        args: i
      });
    },
    onCartChange: ({ channel: t }) => function(...i) {
      return t.invoke({
        namespace: "ecom",
        method: "onCartChange",
        args: i
      });
    },
    openSideCart: ({ channel: t }) => function(...i) {
      return t.invoke({
        namespace: "ecom",
        method: "openSideCart",
        args: i
      });
    },
    refreshCart: ({ channel: t }) => function(...i) {
      return t.invoke({
        namespace: "ecom",
        method: "refreshCart",
        args: i
      });
    }
  }), ji;
}
var cm;
function Ik() {
  return cm || (cm = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.ecom = void 0;
    var t = /* @__PURE__ */ Ek();
    Object.defineProperty(e, "ecom", { enumerable: !0, get: function() {
      return t.ecomRuntime;
    } });
  })(uu)), uu;
}
var Wi = /* @__PURE__ */ Ik();
function A_(e) {
  return e && e.join(",");
}
function uo(e) {
  if (!e)
    return;
  const t = qC(e, "image"), { protocol: r, hash: i, pathname: s } = new URL(t), a = new URLSearchParams(i.replace("#", "")), c = a.get("originHeight"), l = a.get("originWidth"), [d, m] = s.replace("image://v1/", "").split("/"), h = decodeURIComponent(m);
  if (r === zC) {
    const y = { id: d, height: Number(c), width: Number(l) };
    return h ? {
      ...y,
      altText: h,
      filename: h,
      url: e
    } : y;
  }
  return { url: e };
}
function tt(e) {
  if (!e)
    return;
  let t = "";
  return (e.filename || e.altText) && (t = `/${encodeURIComponent(e.filename || e.altText)}`), e.id ? `wix:image://v1/${e.id}${t}#originWidth=${e.width}&originHeight=${e.height}` : e.url;
}
function lo(e) {
  if (!e)
    return;
  const { pathname: t } = new URL(e);
  return {
    relativePath: t,
    // (e.g /product-page/a-product)
    url: e
    // (e.g https://mysite.com/product-page/a-product)
  };
}
function rt(e) {
  if (e)
    return e.url;
}
function nn(e) {
  return Vm(Object.assign(e, { domainToMappings: {
    "www.wixapis.com": [
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    "www.wixgateway.com": [
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    _: [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      },
      {
        srcPath: "/_api/cart",
        destPath: ""
      },
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    "manage._base_domain_": [
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    "editor._base_domain_": [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      }
    ],
    "blocks._base_domain_": [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      }
    ],
    "create.editorx": [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      }
    ],
    "*.dev.wix-code.com": [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      }
    ],
    "www._base_domain_": [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      }
    ],
    "bo._base_domain_": [
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    "wixbo.ai": [
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    "wix-bo.com": [
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    "editor.wixapps.net": [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      }
    ],
    "apps._base_domain_": [
      {
        srcPath: "/ecom/v1/carts",
        destPath: "/v1/carts"
      }
    ],
    "api._api_base_domain_": [
      {
        srcPath: "/cart-v1-proxy",
        destPath: ""
      }
    ],
    "ecom.wixapps.net": [
      {
        srcPath: "/_api/ecom-cart",
        destPath: ""
      }
    ]
  } }));
}
var on = "@wix/auto_sdk_ecom_current-cart";
function bk(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "GET",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.GetCurrentCart",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current",
        data: e,
        host: r
      }),
      params: oa(e),
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            { path: "cart.lineItems.image.urlExpirationDate" },
            {
              path: "cart.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
            },
            { path: "cart.lineItems.serviceProperties.scheduledDate" },
            { path: "cart.lineItems.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            { path: "cart.lineItems.image.focalPoint.x" },
            { path: "cart.lineItems.image.focalPoint.y" },
            { path: "cart.lineItems.physicalProperties.weight" },
            {
              path: "cart.lineItems.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.contactInfo.address.geocode.latitude" },
            { path: "cart.contactInfo.address.geocode.longitude" }
          ]
        }
      ])
    };
  }
  return t;
}
function Sk(e) {
  function t({ host: r }) {
    const i = fe(e, [
      {
        transformFn: A_,
        paths: [{ path: "cartFieldmask" }]
      },
      {
        transformFn: eo,
        paths: [
          { path: "cartInfo.createdDate" },
          { path: "cartInfo.updatedDate" },
          { path: "cartInfo.lineItems.image.urlExpirationDate" },
          {
            path: "cartInfo.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "cartInfo.lineItems.serviceProperties.scheduledDate" },
          { path: "cartInfo.lineItems.serviceProperties.endDate" },
          { path: "lineItems.image.urlExpirationDate" },
          {
            path: "lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "lineItems.serviceProperties.scheduledDate" },
          { path: "lineItems.serviceProperties.endDate" },
          {
            path: "customLineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "customLineItems.serviceProperties.scheduledDate" },
          { path: "customLineItems.serviceProperties.endDate" }
        ]
      },
      {
        transformFn: Bn,
        paths: [
          { path: "cartInfo.lineItems.image.focalPoint.x" },
          { path: "cartInfo.lineItems.image.focalPoint.y" },
          { path: "lineItems.image.focalPoint.x" },
          { path: "lineItems.image.focalPoint.y" },
          { path: "cartInfo.lineItems.physicalProperties.weight" },
          {
            path: "cartInfo.lineItems.catalogOverrideFields.physicalProperties.weight"
          },
          { path: "cartInfo.contactInfo.address.geocode.latitude" },
          { path: "cartInfo.contactInfo.address.geocode.longitude" },
          { path: "lineItems.physicalProperties.weight" },
          { path: "lineItems.catalogOverrideFields.physicalProperties.weight" },
          { path: "customLineItems.physicalProperties.weight" }
        ]
      }
    ]);
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "PATCH",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.UpdateCurrentCart",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current",
        data: i,
        host: r
      }),
      data: i,
      transformResponse: (a) => fe(a, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            { path: "cart.lineItems.image.urlExpirationDate" },
            {
              path: "cart.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
            },
            { path: "cart.lineItems.serviceProperties.scheduledDate" },
            { path: "cart.lineItems.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            { path: "cart.lineItems.image.focalPoint.x" },
            { path: "cart.lineItems.image.focalPoint.y" },
            { path: "cart.lineItems.physicalProperties.weight" },
            {
              path: "cart.lineItems.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.contactInfo.address.geocode.latitude" },
            { path: "cart.contactInfo.address.geocode.longitude" }
          ]
        }
      ])
    };
  }
  return t;
}
function Ck(e) {
  function t({ host: r }) {
    const i = fe(e, [
      {
        transformFn: eo,
        paths: [
          { path: "lineItems.image.urlExpirationDate" },
          {
            path: "lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "lineItems.serviceProperties.scheduledDate" },
          { path: "lineItems.serviceProperties.endDate" },
          {
            path: "customLineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "customLineItems.serviceProperties.scheduledDate" },
          { path: "customLineItems.serviceProperties.endDate" }
        ]
      },
      {
        transformFn: Bn,
        paths: [
          { path: "lineItems.image.focalPoint.x" },
          { path: "lineItems.image.focalPoint.y" },
          { path: "lineItems.physicalProperties.weight" },
          { path: "lineItems.catalogOverrideFields.physicalProperties.weight" },
          { path: "customLineItems.physicalProperties.weight" }
        ]
      }
    ]);
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "POST",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.AddToCurrentCart",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current/add-to-cart",
        data: i,
        host: r
      }),
      data: i,
      transformResponse: (a) => fe(a, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            { path: "cart.lineItems.image.urlExpirationDate" },
            {
              path: "cart.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
            },
            { path: "cart.lineItems.serviceProperties.scheduledDate" },
            { path: "cart.lineItems.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            { path: "cart.lineItems.image.focalPoint.x" },
            { path: "cart.lineItems.image.focalPoint.y" },
            { path: "cart.lineItems.physicalProperties.weight" },
            {
              path: "cart.lineItems.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.contactInfo.address.geocode.latitude" },
            { path: "cart.contactInfo.address.geocode.longitude" }
          ]
        }
      ])
    };
  }
  return t;
}
function Pk(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "POST",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.RemoveLineItemsFromCurrentCart",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current/remove-line-items",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            { path: "cart.lineItems.image.urlExpirationDate" },
            {
              path: "cart.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
            },
            { path: "cart.lineItems.serviceProperties.scheduledDate" },
            { path: "cart.lineItems.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            { path: "cart.lineItems.image.focalPoint.x" },
            { path: "cart.lineItems.image.focalPoint.y" },
            { path: "cart.lineItems.physicalProperties.weight" },
            {
              path: "cart.lineItems.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.contactInfo.address.geocode.latitude" },
            { path: "cart.contactInfo.address.geocode.longitude" }
          ]
        }
      ])
    };
  }
  return t;
}
function Tk(e) {
  function t({ host: r }) {
    const i = fe(e, [
      {
        transformFn: Bn,
        paths: [
          { path: "shippingAddress.geocode.latitude" },
          { path: "shippingAddress.geocode.longitude" },
          { path: "billingAddress.geocode.latitude" },
          { path: "billingAddress.geocode.longitude" }
        ]
      }
    ]);
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "POST",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.CreateCheckoutFromCurrentCart",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current/create-checkout",
        data: i,
        host: r
      }),
      data: i
    };
  }
  return t;
}
function Ak(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "POST",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.RemoveCouponFromCurrentCart",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current/remove-coupon",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            { path: "cart.lineItems.image.urlExpirationDate" },
            {
              path: "cart.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
            },
            { path: "cart.lineItems.serviceProperties.scheduledDate" },
            { path: "cart.lineItems.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            { path: "cart.lineItems.image.focalPoint.x" },
            { path: "cart.lineItems.image.focalPoint.y" },
            { path: "cart.lineItems.physicalProperties.weight" },
            {
              path: "cart.lineItems.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.contactInfo.address.geocode.latitude" },
            { path: "cart.contactInfo.address.geocode.longitude" }
          ]
        }
      ])
    };
  }
  return t;
}
function Ok(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "POST",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.UpdateCurrentCartLineItemQuantity",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current/update-line-items-quantity",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            { path: "cart.lineItems.image.urlExpirationDate" },
            {
              path: "cart.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
            },
            { path: "cart.lineItems.serviceProperties.scheduledDate" },
            { path: "cart.lineItems.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            { path: "cart.lineItems.image.focalPoint.x" },
            { path: "cart.lineItems.image.focalPoint.y" },
            { path: "cart.lineItems.physicalProperties.weight" },
            {
              path: "cart.lineItems.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.contactInfo.address.geocode.latitude" },
            { path: "cart.contactInfo.address.geocode.longitude" }
          ]
        }
      ])
    };
  }
  return t;
}
function Rk(e) {
  function t({ host: r }) {
    const i = fe(e, [
      {
        transformFn: Bn,
        paths: [
          { path: "shippingAddress.geocode.latitude" },
          { path: "shippingAddress.geocode.longitude" },
          { path: "billingAddress.geocode.latitude" },
          { path: "billingAddress.geocode.longitude" }
        ]
      }
    ]);
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "POST",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.EstimateCurrentCartTotals",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current/estimate-totals",
        data: i,
        host: r
      }),
      data: i,
      transformResponse: (a) => fe(a, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            { path: "cart.lineItems.image.urlExpirationDate" },
            {
              path: "cart.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
            },
            { path: "cart.lineItems.serviceProperties.scheduledDate" },
            { path: "cart.lineItems.serviceProperties.endDate" },
            {
              path: "shippingInfo.selectedCarrierServiceOption.logistics.deliveryTimeSlot.from"
            },
            {
              path: "shippingInfo.selectedCarrierServiceOption.logistics.deliveryTimeSlot.to"
            },
            {
              path: "shippingInfo.carrierServiceOptions.shippingOptions.logistics.deliveryTimeSlot.from"
            },
            {
              path: "shippingInfo.carrierServiceOptions.shippingOptions.logistics.deliveryTimeSlot.to"
            },
            { path: "membershipOptions.eligibleMemberships.expirationDate" },
            {
              path: "membershipOptions.invalidMemberships.membership.expirationDate"
            }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            { path: "cart.lineItems.image.focalPoint.x" },
            { path: "cart.lineItems.image.focalPoint.y" },
            { path: "cart.lineItems.physicalProperties.weight" },
            {
              path: "cart.lineItems.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.contactInfo.address.geocode.latitude" },
            { path: "cart.contactInfo.address.geocode.longitude" },
            {
              path: "shippingInfo.selectedCarrierServiceOption.logistics.pickupDetails.address.geocode.latitude"
            },
            {
              path: "shippingInfo.selectedCarrierServiceOption.logistics.pickupDetails.address.geocode.longitude"
            },
            {
              path: "shippingInfo.carrierServiceOptions.shippingOptions.logistics.pickupDetails.address.geocode.latitude"
            },
            {
              path: "shippingInfo.carrierServiceOptions.shippingOptions.logistics.pickupDetails.address.geocode.longitude"
            },
            { path: "appliedDiscounts.merchantDiscount.percentage" }
          ]
        }
      ])
    };
  }
  return t;
}
function Dk(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v1.cart",
      method: "DELETE",
      methodFqn: "com.wix.ecom.cart.api.v1.CurrentCartService.DeleteCurrentCart",
      packageName: on,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: nn({
        protoPath: "/v1/carts/current",
        data: e,
        host: r
      }),
      params: oa(e)
    };
  }
  return t;
}
var O_ = /* @__PURE__ */ ((e) => (e.UNRECOGNISED = "UNRECOGNISED", e.PLAIN_TEXT = "PLAIN_TEXT", e.COLOR = "COLOR", e))(O_ || {}), R_ = /* @__PURE__ */ ((e) => (e.AVAILABLE = "AVAILABLE", e.NOT_FOUND = "NOT_FOUND", e.NOT_AVAILABLE = "NOT_AVAILABLE", e.PARTIALLY_AVAILABLE = "PARTIALLY_AVAILABLE", e))(R_ || {}), D_ = /* @__PURE__ */ ((e) => (e.UNKNOWN_DIMENSIONS_UNIT = "UNKNOWN_DIMENSIONS_UNIT", e.MM = "MM", e.CM = "CM", e.M = "M", e.IN = "IN", e.FT = "FT", e.YD = "YD", e))(D_ || {}), x_ = /* @__PURE__ */ ((e) => (e.UNRECOGNISED = "UNRECOGNISED", e.PHYSICAL = "PHYSICAL", e.DIGITAL = "DIGITAL", e.GIFT_CARD = "GIFT_CARD", e.SERVICE = "SERVICE", e))(x_ || {}), N_ = /* @__PURE__ */ ((e) => (e.UNDEFINED = "UNDEFINED", e.DAY = "DAY", e.WEEK = "WEEK", e.MONTH = "MONTH", e.YEAR = "YEAR", e))(N_ || {}), k_ = /* @__PURE__ */ ((e) => (e.UNSPECIFIED = "UNSPECIFIED", e.SECURE_PICTURE = "SECURE_PICTURE", e.SECURE_VIDEO = "SECURE_VIDEO", e.SECURE_DOCUMENT = "SECURE_DOCUMENT", e.SECURE_MUSIC = "SECURE_MUSIC", e.SECURE_ARCHIVE = "SECURE_ARCHIVE", e.SECURE_RAW = "SECURE_RAW", e))(k_ || {}), $_ = /* @__PURE__ */ ((e) => (e.FULL_PAYMENT_ONLINE = "FULL_PAYMENT_ONLINE", e.FULL_PAYMENT_OFFLINE = "FULL_PAYMENT_OFFLINE", e.MEMBERSHIP = "MEMBERSHIP", e.DEPOSIT_ONLINE = "DEPOSIT_ONLINE", e.MEMBERSHIP_OFFLINE = "MEMBERSHIP_OFFLINE", e.MEMBERSHIP_ONLINE_WITH_OFFLINE_REMAINDER = "MEMBERSHIP_ONLINE_WITH_OFFLINE_REMAINDER", e))($_ || {}), M_ = /* @__PURE__ */ ((e) => (e.BUSINESS = "BUSINESS", e.BILLING = "BILLING", e.SHIPPING = "SHIPPING", e))(M_ || {}), L_ = /* @__PURE__ */ ((e) => (e.PASS_ON = "PASS_ON", e.ABSORBED = "ABSORBED", e))(L_ || {}), F_ = /* @__PURE__ */ ((e) => (e.UNSPECIFIED_WEIGHT_UNIT = "UNSPECIFIED_WEIGHT_UNIT", e.KG = "KG", e.LB = "LB", e))(F_ || {}), U_ = /* @__PURE__ */ ((e) => (e.GLOBAL = "GLOBAL", e.SPECIFIC_ITEMS = "SPECIFIC_ITEMS", e.SHIPPING = "SHIPPING", e))(U_ || {}), q_ = /* @__PURE__ */ ((e) => (e.UNSPECIFIED = "UNSPECIFIED", e.CPF = "CPF", e.CNPJ = "CNPJ", e))(q_ || {}), z_ = /* @__PURE__ */ ((e) => (e.UNDEFINED = "UNDEFINED", e.COUNTRY = "COUNTRY", e.STATE = "STATE", e.COUNTY = "COUNTY", e.CITY = "CITY", e.SPECIAL = "SPECIAL", e))(z_ || {}), j_ = /* @__PURE__ */ ((e) => (e.NO_TAX_COLLECTED = "NO_TAX_COLLECTED", e.MANUAL_RATE = "MANUAL_RATE", e.AUTO_RATE = "AUTO_RATE", e.FALLBACK_RATE = "FALLBACK_RATE", e))(j_ || {}), W_ = /* @__PURE__ */ ((e) => (e.GLOBAL_SETTING_TO_MANUAL = "GLOBAL_SETTING_TO_MANUAL", e.REGION_SETTING_TO_MANUAL = "REGION_SETTING_TO_MANUAL", e))(W_ || {}), B_ = /* @__PURE__ */ ((e) => (e.AUTO_TAX_FAILED = "AUTO_TAX_FAILED", e.AUTO_TAX_DEACTIVATED = "AUTO_TAX_DEACTIVATED", e))(B_ || {}), H_ = /* @__PURE__ */ ((e) => (e.STORE_PICKUP = "STORE_PICKUP", e.PICKUP_POINT = "PICKUP_POINT", e))(H_ || {}), V_ = /* @__PURE__ */ ((e) => (e.HANDLING_FEE = "HANDLING_FEE", e.INSURANCE = "INSURANCE", e))(V_ || {}), G_ = /* @__PURE__ */ ((e) => (e.GLOBAL = "GLOBAL", e.SPECIFIC_ITEMS = "SPECIFIC_ITEMS", e.SHIPPING = "SHIPPING", e))(G_ || {}), K_ = /* @__PURE__ */ ((e) => (e.VALIDATION = "VALIDATION", e.OTHER = "OTHER", e.MAX = "MAX", e.MIN = "MIN", e.MAX_LENGTH = "MAX_LENGTH", e.MIN_LENGTH = "MIN_LENGTH", e.MAX_SIZE = "MAX_SIZE", e.MIN_SIZE = "MIN_SIZE", e.FORMAT = "FORMAT", e.DECIMAL_LTE = "DECIMAL_LTE", e.DECIMAL_GTE = "DECIMAL_GTE", e.DECIMAL_LT = "DECIMAL_LT", e.DECIMAL_GT = "DECIMAL_GT", e.DECIMAL_MAX_SCALE = "DECIMAL_MAX_SCALE", e.INVALID_ENUM_VALUE = "INVALID_ENUM_VALUE", e.REQUIRED_FIELD = "REQUIRED_FIELD", e.FIELD_NOT_ALLOWED = "FIELD_NOT_ALLOWED", e.ONE_OF_ALIGNMENT = "ONE_OF_ALIGNMENT", e.EXACT_LENGTH = "EXACT_LENGTH", e.EXACT_SIZE = "EXACT_SIZE", e.REQUIRED_ONE_OF_FIELD = "REQUIRED_ONE_OF_FIELD", e))(K_ || {}), Z_ = /* @__PURE__ */ ((e) => (e.PUNCH_CARD = "PUNCH_CARD", e.CREDIT = "CREDIT", e))(Z_ || {}), Y_ = /* @__PURE__ */ ((e) => (e.UNKNOWN_ADDITIONAL_FEE_SOURCE = "UNKNOWN_ADDITIONAL_FEE_SOURCE", e.SERVICE_PLUGIN = "SERVICE_PLUGIN", e.ITEM = "ITEM", e.MANUAL = "MANUAL", e.SHIPPING = "SHIPPING", e.PLATFORM = "PLATFORM", e))(Y_ || {}), J_ = /* @__PURE__ */ ((e) => (e.WARNING = "WARNING", e.ERROR = "ERROR", e))(J_ || {}), X_ = /* @__PURE__ */ ((e) => (e.OTHER_DEFAULT = "OTHER_DEFAULT", e))(X_ || {}), Q_ = /* @__PURE__ */ ((e) => (e.LINE_ITEM_DEFAULT = "LINE_ITEM_DEFAULT", e))(Q_ || {}), ev = /* @__PURE__ */ ((e) => (e.UNKNOWN_SUGGESTED_FIX = "UNKNOWN_SUGGESTED_FIX", e.REMOVE_LINE_ITEM = "REMOVE_LINE_ITEM", e))(ev || {}), tv = /* @__PURE__ */ ((e) => (e.UNSPECIFIED = "UNSPECIFIED", e.WEB = "WEB", e.POS = "POS", e.EBAY = "EBAY", e.AMAZON = "AMAZON", e.OTHER_PLATFORM = "OTHER_PLATFORM", e.WIX_APP_STORE = "WIX_APP_STORE", e.WIX_INVOICES = "WIX_INVOICES", e.BACKOFFICE_MERCHANT = "BACKOFFICE_MERCHANT", e.WISH = "WISH", e.CLASS_PASS = "CLASS_PASS", e.GLOBAL_E = "GLOBAL_E", e.FACEBOOK = "FACEBOOK", e.ETSY = "ETSY", e.TIKTOK = "TIKTOK", e.FAIRE_COM = "FAIRE_COM", e.PAYPAL_AGENTIC_CHECKOUT = "PAYPAL_AGENTIC_CHECKOUT", e.STRIPE_AGENTIC_CHECKOUT = "STRIPE_AGENTIC_CHECKOUT", e))(tv || {}), rv = /* @__PURE__ */ ((e) => (e.UNKNOWN = "UNKNOWN", e.ANONYMOUS_VISITOR = "ANONYMOUS_VISITOR", e.MEMBER = "MEMBER", e.WIX_USER = "WIX_USER", e.APP = "APP", e))(rv || {});
async function xk() {
  const { httpClient: e, sideEffects: t } = arguments[0], r = Je({}), i = bk(r);
  t?.onSiteCall?.();
  try {
    const s = await e.request(i);
    return t?.onSuccess?.(s), Ve(
      fe(s.data, [
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.url" }]
        },
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.image" },
            { path: "cart.lineItems.catalogOverrideFields.image" }
          ]
        },
        {
          transformFn: et,
          paths: [{ path: "cart.contactInfo.address" }]
        }
      ])
    )?.cart;
  } catch (s) {
    const a = Ze(
      s,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {},
        singleArgumentUnchanged: !1
      },
      []
    );
    throw t?.onError?.(s), a;
  }
}
async function Nk(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = fe(
    Je({
      cartInfo: e?.cartInfo,
      couponCode: e?.couponCode,
      merchantDiscounts: e?.merchantDiscounts,
      lineItems: e?.lineItems,
      customLineItems: e?.customLineItems
    }),
    [
      {
        transformFn: lo,
        paths: [
          { path: "cartInfo.lineItems.url" },
          { path: "lineItems.url" },
          { path: "customLineItems.url" }
        ]
      },
      {
        transformFn: uo,
        paths: [
          { path: "cartInfo.lineItems.image" },
          { path: "cartInfo.lineItems.catalogOverrideFields.image" },
          { path: "lineItems.image" },
          { path: "lineItems.catalogOverrideFields.image" },
          { path: "customLineItems.media" }
        ]
      },
      {
        transformFn: to,
        paths: [{ path: "cartInfo.contactInfo.address" }]
      }
    ]
  ), s = Sk(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.url" }]
        },
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.image" },
            { path: "cart.lineItems.catalogOverrideFields.image" }
          ]
        },
        {
          transformFn: et,
          paths: [{ path: "cart.contactInfo.address" }]
        }
      ])
    )?.cart;
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          cartInfo: "$[0].cartInfo",
          couponCode: "$[0].couponCode",
          merchantDiscounts: "$[0].merchantDiscounts",
          lineItems: "$[0].lineItems",
          customLineItems: "$[0].customLineItems"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function kk(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = fe(
    Je({
      lineItems: e?.lineItems,
      customLineItems: e?.customLineItems,
      businessLocationId: e?.businessLocationId
    }),
    [
      {
        transformFn: lo,
        paths: [{ path: "lineItems.url" }, { path: "customLineItems.url" }]
      },
      {
        transformFn: uo,
        paths: [
          { path: "lineItems.image" },
          { path: "lineItems.catalogOverrideFields.image" },
          { path: "customLineItems.media" }
        ]
      }
    ]
  ), s = Ck(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.url" }]
        },
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.image" },
            { path: "cart.lineItems.catalogOverrideFields.image" }
          ]
        },
        {
          transformFn: et,
          paths: [{ path: "cart.contactInfo.address" }]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          lineItems: "$[0].lineItems",
          customLineItems: "$[0].customLineItems",
          businessLocationId: "$[0].businessLocationId"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function $k(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    lineItemIds: e
  }), s = Pk(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.url" }]
        },
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.image" },
            { path: "cart.lineItems.catalogOverrideFields.image" }
          ]
        },
        {
          transformFn: et,
          paths: [{ path: "cart.contactInfo.address" }]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { lineItemIds: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["lineItemIds"]
    );
    throw r?.onError?.(a), c;
  }
}
async function Mk(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = fe(
    Je({
      channelType: e?.channelType,
      shippingAddress: e?.shippingAddress,
      billingAddress: e?.billingAddress,
      selectedShippingOption: e?.selectedShippingOption,
      email: e?.email
    }),
    [
      {
        transformFn: to,
        paths: [{ path: "shippingAddress" }, { path: "billingAddress" }]
      }
    ]
  ), s = Tk(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(a.data);
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          channelType: "$[0].channelType",
          shippingAddress: "$[0].shippingAddress",
          billingAddress: "$[0].billingAddress",
          selectedShippingOption: "$[0].selectedShippingOption",
          email: "$[0].email"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function Lk() {
  const { httpClient: e, sideEffects: t } = arguments[0], r = Je({}), i = Ak(r);
  t?.onSiteCall?.();
  try {
    const s = await e.request(i);
    return t?.onSuccess?.(s), Ve(
      fe(s.data, [
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.url" }]
        },
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.image" },
            { path: "cart.lineItems.catalogOverrideFields.image" }
          ]
        },
        {
          transformFn: et,
          paths: [{ path: "cart.contactInfo.address" }]
        }
      ])
    );
  } catch (s) {
    const a = Ze(
      s,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {},
        singleArgumentUnchanged: !1
      },
      []
    );
    throw t?.onError?.(s), a;
  }
}
async function Fk(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    lineItems: e
  }), s = Ok(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.url" }]
        },
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.image" },
            { path: "cart.lineItems.catalogOverrideFields.image" }
          ]
        },
        {
          transformFn: et,
          paths: [{ path: "cart.contactInfo.address" }]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { lineItems: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["lineItems"]
    );
    throw r?.onError?.(a), c;
  }
}
async function Uk(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = fe(
    Je({
      selectedShippingOption: e?.selectedShippingOption,
      shippingAddress: e?.shippingAddress,
      billingAddress: e?.billingAddress,
      selectedMemberships: e?.selectedMemberships,
      calculateTax: e?.calculateTax,
      calculateShipping: e?.calculateShipping,
      calculateAdditionalFees: e?.calculateAdditionalFees
    }),
    [
      {
        transformFn: to,
        paths: [{ path: "shippingAddress" }, { path: "billingAddress" }]
      }
    ]
  ), s = Rk(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.url" }]
        },
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.image" },
            { path: "cart.lineItems.catalogOverrideFields.image" }
          ]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.contactInfo.address" },
            {
              path: "shippingInfo.selectedCarrierServiceOption.logistics.pickupDetails.address"
            },
            {
              path: "shippingInfo.carrierServiceOptions.shippingOptions.logistics.pickupDetails.address"
            }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          selectedShippingOption: "$[0].selectedShippingOption",
          shippingAddress: "$[0].shippingAddress",
          billingAddress: "$[0].billingAddress",
          selectedMemberships: "$[0].selectedMemberships",
          calculateTax: "$[0].calculateTax",
          calculateShipping: "$[0].calculateShipping",
          calculateAdditionalFees: "$[0].calculateAdditionalFees"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function qk() {
  const { httpClient: e, sideEffects: t } = arguments[0], r = Je({}), i = Dk(r);
  t?.onSiteCall?.();
  try {
    const s = await e.request(i);
    t?.onSuccess?.(s);
  } catch (s) {
    const a = Ze(
      s,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {},
        singleArgumentUnchanged: !1
      },
      []
    );
    throw t?.onError?.(s), a;
  }
}
function zk(e) {
  return () => xk(
    // @ts-ignore
    { httpClient: e }
  );
}
function jk(e) {
  return (t) => Nk(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function Wk(e) {
  return (t) => kk(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function Bk(e) {
  return (t) => $k(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function Hk(e) {
  return (t) => Mk(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function Vk(e) {
  return () => Lk(
    // @ts-ignore
    { httpClient: e }
  );
}
function Gk(e) {
  return (t) => Fk(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function Kk(e) {
  return (t) => Uk(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function Zk(e) {
  return () => qk(
    // @ts-ignore
    { httpClient: e }
  );
}
var Yk = Ku(
  "wix.ecom.v1.cart_deleted",
  !0,
  (e) => Ve(
    fe(e, [
      {
        transformFn: Xe,
        paths: [
          { path: "undefined.createdDate" },
          { path: "undefined.updatedDate" },
          {
            path: "undefined.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "undefined.lineItems.serviceProperties.scheduledDate" },
          { path: "undefined.lineItems.serviceProperties.endDate" },
          { path: "metadata.eventTime" }
        ]
      },
      {
        transformFn: rt,
        paths: [{ path: "undefined.lineItems.url" }]
      },
      {
        transformFn: tt,
        paths: [
          { path: "undefined.lineItems.image" },
          { path: "undefined.lineItems.catalogOverrideFields.image" }
        ]
      },
      {
        transformFn: Qe,
        paths: [
          { path: "undefined.lineItems.physicalProperties.weight" },
          {
            path: "undefined.lineItems.catalogOverrideFields.physicalProperties.weight"
          }
        ]
      },
      {
        transformFn: et,
        paths: [{ path: "undefined.contactInfo.address" }]
      }
    ])
  )
)(), Jk = Ku(
  "wix.ecom.v1.cart_updated",
  !0,
  (e) => Ve(
    fe(e, [
      {
        transformFn: Xe,
        paths: [
          { path: "entity.createdDate" },
          { path: "entity.updatedDate" },
          {
            path: "entity.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "entity.lineItems.serviceProperties.scheduledDate" },
          { path: "entity.lineItems.serviceProperties.endDate" },
          { path: "metadata.eventTime" },
          { path: "modifiedFields.createdDate" },
          { path: "modifiedFields.updatedDate" },
          {
            path: "modifiedFields.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          {
            path: "modifiedFields.lineItems.serviceProperties.scheduledDate"
          },
          { path: "modifiedFields.lineItems.serviceProperties.endDate" }
        ]
      },
      {
        transformFn: rt,
        paths: [
          { path: "entity.lineItems.url" },
          { path: "modifiedFields.lineItems.url" }
        ]
      },
      {
        transformFn: tt,
        paths: [
          { path: "entity.lineItems.image" },
          { path: "entity.lineItems.catalogOverrideFields.image" },
          { path: "modifiedFields.lineItems.image" },
          { path: "modifiedFields.lineItems.catalogOverrideFields.image" }
        ]
      },
      {
        transformFn: Qe,
        paths: [
          { path: "entity.lineItems.physicalProperties.weight" },
          {
            path: "entity.lineItems.catalogOverrideFields.physicalProperties.weight"
          },
          { path: "modifiedFields.lineItems.physicalProperties.weight" },
          {
            path: "modifiedFields.lineItems.catalogOverrideFields.physicalProperties.weight"
          }
        ]
      },
      {
        transformFn: et,
        paths: [
          { path: "entity.contactInfo.address" },
          { path: "modifiedFields.contactInfo.address" }
        ]
      }
    ])
  )
)(), Xk = Ku(
  "wix.ecom.v1.cart_created",
  !0,
  (e) => Ve(
    fe(e, [
      {
        transformFn: Xe,
        paths: [
          { path: "entity.createdDate" },
          { path: "entity.updatedDate" },
          {
            path: "entity.lineItems.subscriptionOptionInfo.subscriptionSettings.startDate"
          },
          { path: "entity.lineItems.serviceProperties.scheduledDate" },
          { path: "entity.lineItems.serviceProperties.endDate" },
          { path: "metadata.eventTime" }
        ]
      },
      {
        transformFn: rt,
        paths: [{ path: "entity.lineItems.url" }]
      },
      {
        transformFn: tt,
        paths: [
          { path: "entity.lineItems.image" },
          { path: "entity.lineItems.catalogOverrideFields.image" }
        ]
      },
      {
        transformFn: Qe,
        paths: [
          { path: "entity.lineItems.physicalProperties.weight" },
          {
            path: "entity.lineItems.catalogOverrideFields.physicalProperties.weight"
          }
        ]
      },
      {
        transformFn: et,
        paths: [{ path: "entity.contactInfo.address" }]
      }
    ])
  )
)(), Qk = /* @__PURE__ */ Ye(zk), nv = /* @__PURE__ */ Ye(jk), e$ = /* @__PURE__ */ Ye(Wk), t$ = /* @__PURE__ */ Ye(Bk), r$ = /* @__PURE__ */ Ye(Hk), n$ = /* @__PURE__ */ Ye(Vk), i$ = /* @__PURE__ */ Ye(Gk), o$ = /* @__PURE__ */ Ye(Kk), s$ = /* @__PURE__ */ Ye(Zk), a$ = Zu(Yk), c$ = Zu(Jk), u$ = Zu(Xk);
const l$ = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  AdditionalFeeSource: Y_,
  AppliedDiscountDiscountType: G_,
  BalanceType: Z_,
  ChannelType: tv,
  ChargeType: V_,
  DescriptionLineType: O_,
  DimensionsUnit: D_,
  DiscountType: U_,
  FallbackReason: B_,
  FileType: k_,
  ItemAvailabilityStatus: R_,
  ItemTypePreset: x_,
  JurisdictionType: z_,
  ManualCalculationReason: W_,
  NameInLineItem: Q_,
  NameInOther: X_,
  PaymentOptionType: $_,
  PickupMethod: H_,
  PlatformFeeChargeType: L_,
  RateType: j_,
  RuleType: K_,
  Severity: J_,
  SubscriptionFrequency: N_,
  SuggestedFix: ev,
  TaxableAddressType: M_,
  VatType: q_,
  WebhookIdentityType: rv,
  WeightUnit: F_,
  addToCurrentCart: e$,
  createCheckoutFromCurrentCart: r$,
  deleteCurrentCart: s$,
  estimateCurrentCartTotals: o$,
  getCurrentCart: Qk,
  onCartCreated: u$,
  onCartDeleted: a$,
  onCartUpdated: c$,
  removeCouponFromCurrentCart: n$,
  removeLineItemsFromCurrentCart: t$,
  updateCurrentCart: nv,
  updateCurrentCartLineItemQuantity: i$
}, Symbol.toStringTag, { value: "Module" }));
function qt(e) {
  return Vm(Object.assign(e, { domainToMappings: {
    "api._api_base_domain_": [
      {
        srcPath: "/cart-v2",
        destPath: ""
      }
    ],
    _: [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "*.dev.wix-code.com": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "www._base_domain_": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "editor._base_domain_": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "blocks._base_domain_": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "create.editorx": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "apps._base_domain_": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "manage._base_domain_": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "bo._base_domain_": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "wixbo.ai": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "wix-bo.com": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ],
    "www.wixapis.com": [
      {
        srcPath: "/ecom/v2/carts",
        destPath: "/v2/carts"
      }
    ],
    "editor.wixapps.net": [
      {
        srcPath: "/_api/cart-v2",
        destPath: ""
      }
    ]
  } }));
}
var zt = "@wix/auto_sdk_ecom_current-cart-v-2";
function d$(e) {
  function t({ host: r }) {
    const i = fe(e, [
      {
        transformFn: eo,
        paths: [
          { path: "cart.createdDate" },
          { path: "cart.updatedDate" },
          {
            path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
          },
          { path: "cart.lineItems.attributes.image.urlExpirationDate" },
          {
            path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
          },
          { path: "cart.lineItems.attributes.serviceProperties.scheduledDate" },
          { path: "cart.lineItems.attributes.serviceProperties.endDate" },
          {
            path: "catalogItems.catalogOverrideFields.image.urlExpirationDate"
          },
          { path: "customItems.attributes.image.urlExpirationDate" },
          { path: "customItems.attributes.serviceProperties.scheduledDate" },
          { path: "customItems.attributes.serviceProperties.endDate" },
          {
            path: "customItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
          }
        ]
      },
      {
        transformFn: Bn,
        paths: [
          {
            path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
          },
          { path: "cart.lineItems.attributes.physicalProperties.weight" },
          { path: "cart.deliveryInfo.address.geocode.latitude" },
          { path: "cart.deliveryInfo.address.geocode.longitude" },
          { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
          { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
          { path: "cart.legacyFields.discounts.merchantDiscount.percentage" },
          {
            path: "catalogItems.catalogOverrideFields.physicalProperties.weight"
          },
          { path: "customItems.attributes.physicalProperties.weight" }
        ]
      }
    ]);
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.CreateCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current",
        data: i,
        host: r
      }),
      data: i,
      transformResponse: (a) => fe(a, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function f$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "GET",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.GetCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current",
        data: e,
        host: r
      }),
      params: oa(e),
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function h$(e) {
  function t({ host: r }) {
    const i = fe(e, [
      {
        transformFn: A_,
        paths: [{ path: "fieldMask" }]
      },
      {
        transformFn: eo,
        paths: [
          { path: "cart.createdDate" },
          { path: "cart.updatedDate" },
          {
            path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
          },
          { path: "cart.lineItems.attributes.image.urlExpirationDate" },
          {
            path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
          },
          { path: "cart.lineItems.attributes.serviceProperties.scheduledDate" },
          { path: "cart.lineItems.attributes.serviceProperties.endDate" }
        ]
      },
      {
        transformFn: Bn,
        paths: [
          {
            path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
          },
          { path: "cart.lineItems.attributes.physicalProperties.weight" },
          { path: "cart.deliveryInfo.address.geocode.latitude" },
          { path: "cart.deliveryInfo.address.geocode.longitude" },
          { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
          { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
          { path: "cart.legacyFields.discounts.merchantDiscount.percentage" }
        ]
      }
    ]);
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "PATCH",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.UpdateCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current",
        data: i,
        host: r
      }),
      data: i,
      transformResponse: (a) => fe(a, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function p$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "DELETE",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.DeleteCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current",
        data: e,
        host: r
      }),
      params: oa(e)
    };
  }
  return t;
}
function m$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.RefreshCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/refresh",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function g$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.CalculateCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/calculate",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" },
            {
              path: "summary.paymentSummary.subscriptionCharges.charges.cycleBillingDate"
            }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function _$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.EstimateCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/estimate",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" },
            {
              path: "summary.paymentSummary.subscriptionCharges.charges.cycleBillingDate"
            }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function v$(e) {
  function t({ host: r }) {
    const i = fe(e, [
      {
        transformFn: Bn,
        paths: [
          {
            path: "catalogItems.catalogOverrideFields.physicalProperties.weight"
          },
          { path: "customItems.attributes.physicalProperties.weight" }
        ]
      },
      {
        transformFn: eo,
        paths: [
          {
            path: "catalogItems.catalogOverrideFields.image.urlExpirationDate"
          },
          { path: "customItems.attributes.image.urlExpirationDate" },
          { path: "customItems.attributes.serviceProperties.scheduledDate" },
          { path: "customItems.attributes.serviceProperties.endDate" },
          {
            path: "customItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
          }
        ]
      }
    ]);
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.AddLineItemsToCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/add-line-items",
        data: i,
        host: r
      }),
      data: i,
      transformResponse: (a) => fe(a, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function y$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.RemoveLineItemsFromCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/remove-line-items",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function w$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.UpdateLineItemsInCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/update-line-items",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function E$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.AddCouponToCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/add-coupon",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function I$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.RemoveCouponFromCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/remove-coupon",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function b$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.SetDeliveryMethodForCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/set-delivery-method",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function S$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.RemoveDeliveryMethodFromCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/remove-delivery-method",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function C$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.AddGiftCardToCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/add-gift-card",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function P$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.RemoveGiftCardFromCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/remove-gift-card",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
function T$(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.ecom.v2.cart",
      method: "POST",
      methodFqn: "wix.ecom.cart.v2.CurrentCartService.UpdateFormSubmissionsInCurrentCart",
      packageName: zt,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: qt({
        protoPath: "/v2/carts/current/update-forms-submission",
        data: e,
        host: r
      }),
      data: e,
      transformResponse: (s) => fe(s, [
        {
          transformFn: Xe,
          paths: [
            { path: "cart.createdDate" },
            { path: "cart.updatedDate" },
            {
              path: "cart.lineItems.source.catalogOverrideFields.image.urlExpirationDate"
            },
            { path: "cart.lineItems.attributes.image.urlExpirationDate" },
            {
              path: "cart.lineItems.attributes.subscriptionInfo.subscriptionSettings.startDate"
            },
            {
              path: "cart.lineItems.attributes.serviceProperties.scheduledDate"
            },
            { path: "cart.lineItems.attributes.serviceProperties.endDate" }
          ]
        },
        {
          transformFn: Qe,
          paths: [
            {
              path: "cart.lineItems.source.catalogOverrideFields.physicalProperties.weight"
            },
            { path: "cart.lineItems.attributes.physicalProperties.weight" },
            { path: "cart.deliveryInfo.address.geocode.latitude" },
            { path: "cart.deliveryInfo.address.geocode.longitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.latitude" },
            { path: "cart.paymentInfo.billingAddress.geocode.longitude" },
            {
              path: "cart.legacyFields.discounts.merchantDiscount.percentage"
            }
          ]
        }
      ])
    };
  }
  return t;
}
var iv = /* @__PURE__ */ ((e) => (e.UNRECOGNISED = "UNRECOGNISED", e.PLAIN_TEXT = "PLAIN_TEXT", e.COLOR = "COLOR", e))(iv || {}), ov = /* @__PURE__ */ ((e) => (e.UNKNOWN_DIMENSIONS_UNIT = "UNKNOWN_DIMENSIONS_UNIT", e.MM = "MM", e.CM = "CM", e.M = "M", e.IN = "IN", e.FT = "FT", e.YD = "YD", e))(ov || {}), sv = /* @__PURE__ */ ((e) => (e.FULL_PAYMENT_ONLINE = "FULL_PAYMENT_ONLINE", e.FULL_PAYMENT_OFFLINE = "FULL_PAYMENT_OFFLINE", e.MEMBERSHIP = "MEMBERSHIP", e.DEPOSIT_ONLINE = "DEPOSIT_ONLINE", e.MEMBERSHIP_OFFLINE = "MEMBERSHIP_OFFLINE", e.MEMBERSHIP_ONLINE_WITH_OFFLINE_REMAINDER = "MEMBERSHIP_ONLINE_WITH_OFFLINE_REMAINDER", e))(sv || {}), av = /* @__PURE__ */ ((e) => (e.UNRECOGNISED = "UNRECOGNISED", e.PHYSICAL = "PHYSICAL", e.DIGITAL = "DIGITAL", e.GIFT_CARD = "GIFT_CARD", e.SERVICE = "SERVICE", e))(av || {}), cv = /* @__PURE__ */ ((e) => (e.UNDEFINED = "UNDEFINED", e.DAY = "DAY", e.WEEK = "WEEK", e.MONTH = "MONTH", e.YEAR = "YEAR", e))(cv || {}), uv = /* @__PURE__ */ ((e) => (e.UNSPECIFIED = "UNSPECIFIED", e.SECURE_PICTURE = "SECURE_PICTURE", e.SECURE_VIDEO = "SECURE_VIDEO", e.SECURE_DOCUMENT = "SECURE_DOCUMENT", e.SECURE_MUSIC = "SECURE_MUSIC", e.SECURE_ARCHIVE = "SECURE_ARCHIVE", e.SECURE_RAW = "SECURE_RAW", e))(uv || {}), lv = /* @__PURE__ */ ((e) => (e.BUSINESS = "BUSINESS", e.BILLING = "BILLING", e.SHIPPING = "SHIPPING", e))(lv || {}), dv = /* @__PURE__ */ ((e) => (e.IN_STOCK = "IN_STOCK", e.PARTIALLY_IN_STOCK = "PARTIALLY_IN_STOCK", e.OUT_OF_STOCK = "OUT_OF_STOCK", e.REMOVED_FROM_CATALOG = "REMOVED_FROM_CATALOG", e))(dv || {}), fv = /* @__PURE__ */ ((e) => (e.AUTOMATIC_RULE = "AUTOMATIC_RULE", e.COUPON = "COUPON", e))(fv || {}), hv = /* @__PURE__ */ ((e) => (e.UNSPECIFIED = "UNSPECIFIED", e.WEB = "WEB", e.POS = "POS", e.EBAY = "EBAY", e.AMAZON = "AMAZON", e.OTHER_PLATFORM = "OTHER_PLATFORM", e.WIX_APP_STORE = "WIX_APP_STORE", e.WIX_INVOICES = "WIX_INVOICES", e.BACKOFFICE_MERCHANT = "BACKOFFICE_MERCHANT", e.WISH = "WISH", e.CLASS_PASS = "CLASS_PASS", e.GLOBAL_E = "GLOBAL_E", e.FACEBOOK = "FACEBOOK", e.ETSY = "ETSY", e.TIKTOK = "TIKTOK", e.FAIRE_COM = "FAIRE_COM", e.PAYPAL_AGENTIC_CHECKOUT = "PAYPAL_AGENTIC_CHECKOUT", e.STRIPE_AGENTIC_CHECKOUT = "STRIPE_AGENTIC_CHECKOUT", e))(hv || {}), pv = /* @__PURE__ */ ((e) => (e.UNSPECIFIED = "UNSPECIFIED", e.CPF = "CPF", e.CNPJ = "CNPJ", e))(pv || {}), mv = /* @__PURE__ */ ((e) => (e.UNSPECIFIED_WEIGHT_UNIT = "UNSPECIFIED_WEIGHT_UNIT", e.KG = "KG", e.LB = "LB", e))(mv || {}), gv = /* @__PURE__ */ ((e) => (e.UNKNOWN_DISCOUNT_SCOPE = "UNKNOWN_DISCOUNT_SCOPE", e.CART_SUBTOTAL = "CART_SUBTOTAL", e.LINE_ITEM = "LINE_ITEM", e.DELIVERY = "DELIVERY", e))(gv || {}), _v = /* @__PURE__ */ ((e) => (e.GLOBAL = "GLOBAL", e.SPECIFIC_ITEMS = "SPECIFIC_ITEMS", e.SHIPPING = "SHIPPING", e))(_v || {}), vv = /* @__PURE__ */ ((e) => (e.UNKNOWN_ADDITIONAL_FEE_SOURCE = "UNKNOWN_ADDITIONAL_FEE_SOURCE", e.SERVICE_PLUGIN = "SERVICE_PLUGIN", e.LINE_ITEM = "LINE_ITEM", e.DELIVERY = "DELIVERY", e.PLATFORM = "PLATFORM", e))(vv || {}), yv = /* @__PURE__ */ ((e) => (e.VALIDATION = "VALIDATION", e.OTHER = "OTHER", e.MAX = "MAX", e.MIN = "MIN", e.MAX_LENGTH = "MAX_LENGTH", e.MIN_LENGTH = "MIN_LENGTH", e.MAX_SIZE = "MAX_SIZE", e.MIN_SIZE = "MIN_SIZE", e.FORMAT = "FORMAT", e.DECIMAL_LTE = "DECIMAL_LTE", e.DECIMAL_GTE = "DECIMAL_GTE", e.DECIMAL_LT = "DECIMAL_LT", e.DECIMAL_GT = "DECIMAL_GT", e.DECIMAL_MAX_SCALE = "DECIMAL_MAX_SCALE", e.INVALID_ENUM_VALUE = "INVALID_ENUM_VALUE", e.REQUIRED_FIELD = "REQUIRED_FIELD", e.FIELD_NOT_ALLOWED = "FIELD_NOT_ALLOWED", e.ONE_OF_ALIGNMENT = "ONE_OF_ALIGNMENT", e.EXACT_LENGTH = "EXACT_LENGTH", e.EXACT_SIZE = "EXACT_SIZE", e.REQUIRED_ONE_OF_FIELD = "REQUIRED_ONE_OF_FIELD", e))(yv || {}), wv = /* @__PURE__ */ ((e) => (e.WARNING = "WARNING", e.ERROR = "ERROR", e))(wv || {}), Ev = /* @__PURE__ */ ((e) => (e.OTHER_DEFAULT = "OTHER_DEFAULT", e))(Ev || {}), Iv = /* @__PURE__ */ ((e) => (e.LINE_ITEM_DEFAULT = "LINE_ITEM_DEFAULT", e))(Iv || {}), bv = /* @__PURE__ */ ((e) => (e.UNKNOWN_SUGGESTED_FIX = "UNKNOWN_SUGGESTED_FIX", e.REMOVE_LINE_ITEM = "REMOVE_LINE_ITEM", e))(bv || {}), Sv = /* @__PURE__ */ ((e) => (e.GLOBAL = "GLOBAL", e.LINE_ITEM = "LINE_ITEM", e.DISCOUNT = "DISCOUNT", e.DELIVERY = "DELIVERY", e.TAX = "TAX", e.MEMBERSHIP = "MEMBERSHIP", e.GIFT_CARD = "GIFT_CARD", e))(Sv || {}), Cv = /* @__PURE__ */ ((e) => (e.GENERAL_CODE = "GENERAL_CODE", e.CUSTOM_VALIDATION = "CUSTOM_VALIDATION", e.EMPTY_CART = "EMPTY_CART", e.LINE_ITEMS_OUT_OF_STOCK = "LINE_ITEMS_OUT_OF_STOCK", e.MEMBERS_ONLY_ITEM = "MEMBERS_ONLY_ITEM", e.INVALID_COUPON_CODE = "INVALID_COUPON_CODE", e.INVALID_COUPON_STATUS = "INVALID_COUPON_STATUS", e.CANNOT_APPLY_COUPON_DISCOUNT_WHEN_PURCHASING_GIFT_CARD = "CANNOT_APPLY_COUPON_DISCOUNT_WHEN_PURCHASING_GIFT_CARD", e.MISSING_DELIVERY_ADDRESS = "MISSING_DELIVERY_ADDRESS", e.MISSING_DELIVERY_METHOD = "MISSING_DELIVERY_METHOD", e.DELIVERY_METHOD_NO_LONGER_AVAILABLE = "DELIVERY_METHOD_NO_LONGER_AVAILABLE", e.DELIVERY_METHOD_NOT_APPLIED_TO_ALL_LINE_ITEMS = "DELIVERY_METHOD_NOT_APPLIED_TO_ALL_LINE_ITEMS", e.INVALID_GIFT_CARD_CODE = "INVALID_GIFT_CARD_CODE", e.INVALID_GIFT_CARD_STATUS = "INVALID_GIFT_CARD_STATUS", e.CANNOT_PAY_FOR_GIFT_CARD_WITH_GIFT_CARD = "CANNOT_PAY_FOR_GIFT_CARD_WITH_GIFT_CARD", e))(Cv || {}), Pv = /* @__PURE__ */ ((e) => (e.WARNING = "WARNING", e.ERROR = "ERROR", e))(Pv || {}), Tv = /* @__PURE__ */ ((e) => (e.UNKNOWN_INVALID_COUPON_REASON = "UNKNOWN_INVALID_COUPON_REASON", e.EXPIRED = "EXPIRED", e.DISABLED = "DISABLED", e.INACTIVE = "INACTIVE", e.MAX_USAGE_EXCEEDED = "MAX_USAGE_EXCEEDED", e.MAX_USAGE_PER_CUSTOMER_EXCEEDED = "MAX_USAGE_PER_CUSTOMER_EXCEEDED", e.NOT_APPLICABLE_TO_SUBSCRIPTIONS = "NOT_APPLICABLE_TO_SUBSCRIPTIONS", e.NOT_APPLICABLE_TO_SELECTED_LINE_ITEMS = "NOT_APPLICABLE_TO_SELECTED_LINE_ITEMS", e.MIN_LINE_ITEM_QUANTITY_NOT_REACHED = "MIN_LINE_ITEM_QUANTITY_NOT_REACHED", e.MIN_SUBTOTAL_NOT_REACHED = "MIN_SUBTOTAL_NOT_REACHED", e))(Tv || {}), Av = /* @__PURE__ */ ((e) => (e.UNKNOWN_INVALID_GIFT_CARD_REASON = "UNKNOWN_INVALID_GIFT_CARD_REASON", e.EXPIRED = "EXPIRED", e.DISABLED = "DISABLED", e.EMPTY_BALANCE = "EMPTY_BALANCE", e))(Av || {}), Ov = /* @__PURE__ */ ((e) => (e.SKIP_VALIDATIONS = "SKIP_VALIDATIONS", e.PRE_CHECKOUT_VALIDATIONS = "PRE_CHECKOUT_VALIDATIONS", e.CHECKOUT_VALIDATIONS = "CHECKOUT_VALIDATIONS", e))(Ov || {}), Rv = /* @__PURE__ */ ((e) => (e.UNKNOWN = "UNKNOWN", e.ANONYMOUS_VISITOR = "ANONYMOUS_VISITOR", e.MEMBER = "MEMBER", e.WIX_USER = "WIX_USER", e.APP = "APP", e))(Rv || {}), Dv = /* @__PURE__ */ ((e) => (e.INITIALIZATION = "INITIALIZATION", e.IN_PROGRESS = "IN_PROGRESS", e.ORDER_CREATION = "ORDER_CREATION", e))(Dv || {}), xv = /* @__PURE__ */ ((e) => (e.UNDEFINED = "UNDEFINED", e.COUNTRY = "COUNTRY", e.STATE = "STATE", e.COUNTY = "COUNTY", e.CITY = "CITY", e.SPECIAL = "SPECIAL", e))(xv || {}), Nv = /* @__PURE__ */ ((e) => (e.NO_TAX_COLLECTED = "NO_TAX_COLLECTED", e.MANUAL_RATE = "MANUAL_RATE", e.AUTO_RATE = "AUTO_RATE", e.FALLBACK_RATE = "FALLBACK_RATE", e))(Nv || {}), kv = /* @__PURE__ */ ((e) => (e.GLOBAL_SETTING_TO_MANUAL = "GLOBAL_SETTING_TO_MANUAL", e.REGION_SETTING_TO_MANUAL = "REGION_SETTING_TO_MANUAL", e))(kv || {}), $v = /* @__PURE__ */ ((e) => (e.AUTO_TAX_FAILED = "AUTO_TAX_FAILED", e.AUTO_TAX_DEACTIVATED = "AUTO_TAX_DEACTIVATED", e))($v || {}), Mv = /* @__PURE__ */ ((e) => (e.STORE_PICKUP = "STORE_PICKUP", e.PICKUP_POINT = "PICKUP_POINT", e))(Mv || {}), Lv = /* @__PURE__ */ ((e) => (e.HANDLING_FEE = "HANDLING_FEE", e.INSURANCE = "INSURANCE", e))(Lv || {}), Fv = /* @__PURE__ */ ((e) => (e.PUNCH_CARD = "PUNCH_CARD", e.CREDIT = "CREDIT", e))(Fv || {}), Uv = /* @__PURE__ */ ((e) => (e.UNKNOWN_ADDITIONAL_FEE_SOURCE = "UNKNOWN_ADDITIONAL_FEE_SOURCE", e.SERVICE_PLUGIN = "SERVICE_PLUGIN", e.ITEM = "ITEM", e.MANUAL = "MANUAL", e.SHIPPING = "SHIPPING", e.PLATFORM = "PLATFORM", e))(Uv || {}), qv = /* @__PURE__ */ ((e) => (e.PASS_ON = "PASS_ON", e.ABSORBED = "ABSORBED", e))(qv || {});
async function A$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = fe(
    Je({
      cart: e?.cart,
      catalogItems: e?.catalogItems,
      customItems: e?.customItems,
      coupons: e?.coupons,
      deliveryMethod: e?.deliveryMethod,
      giftCards: e?.giftCards
    }),
    [
      {
        transformFn: uo,
        paths: [
          { path: "cart.lineItems.source.catalogOverrideFields.image" },
          { path: "cart.lineItems.attributes.image" },
          { path: "catalogItems.catalogOverrideFields.image" },
          { path: "customItems.attributes.image" }
        ]
      },
      {
        transformFn: lo,
        paths: [
          { path: "cart.lineItems.attributes.url" },
          { path: "customItems.attributes.url" }
        ]
      },
      {
        transformFn: to,
        paths: [
          { path: "cart.deliveryInfo.address" },
          { path: "cart.paymentInfo.billingAddress" }
        ]
      }
    ]
  ), s = d$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          cart: "$[0].cart",
          catalogItems: "$[0].catalogItems",
          customItems: "$[0].customItems",
          coupons: "$[0].coupons",
          deliveryMethod: "$[0].deliveryMethod",
          giftCards: "$[0].giftCards"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function O$() {
  const { httpClient: e, sideEffects: t } = arguments[0], r = Je({}), i = f$(r);
  t?.onSiteCall?.();
  try {
    const s = await e.request(i);
    return t?.onSuccess?.(s), Ve(
      fe(s.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (s) {
    const a = Ze(
      s,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {},
        singleArgumentUnchanged: !1
      },
      []
    );
    throw t?.onError?.(s), a;
  }
}
async function R$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = fe(
    Je({ cart: e }),
    [
      {
        transformFn: uo,
        paths: [
          { path: "cart.lineItems.source.catalogOverrideFields.image" },
          { path: "cart.lineItems.attributes.image" }
        ]
      },
      {
        transformFn: lo,
        paths: [{ path: "cart.lineItems.attributes.url" }]
      },
      {
        transformFn: to,
        paths: [
          { path: "cart.deliveryInfo.address" },
          { path: "cart.paymentInfo.billingAddress" }
        ]
      }
    ]
  ), s = h$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { cart: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["cart"]
    );
    throw r?.onError?.(a), c;
  }
}
async function D$() {
  const { httpClient: e, sideEffects: t } = arguments[0], r = Je({}), i = p$(r);
  t?.onSiteCall?.();
  try {
    const s = await e.request(i);
    t?.onSuccess?.(s);
  } catch (s) {
    const a = Ze(
      s,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {},
        singleArgumentUnchanged: !1
      },
      []
    );
    throw t?.onError?.(s), a;
  }
}
async function x$() {
  const { httpClient: e, sideEffects: t } = arguments[0], r = Je({}), i = m$(r);
  t?.onSiteCall?.();
  try {
    const s = await e.request(i);
    return t?.onSuccess?.(s), Ve(
      fe(s.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (s) {
    const a = Ze(
      s,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {},
        singleArgumentUnchanged: !1
      },
      []
    );
    throw t?.onError?.(s), a;
  }
}
async function N$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    refreshCart: e?.refreshCart
  }), s = g$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { refreshCart: "$[0].refreshCart" },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function k$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    refreshCart: e?.refreshCart,
    validationConfig: e?.validationConfig,
    calculateOrderDiscounts: e?.calculateOrderDiscounts,
    calculateDelivery: e?.calculateDelivery,
    calculateAdditionalFees: e?.calculateAdditionalFees,
    calculateTax: e?.calculateTax,
    calculateGiftCards: e?.calculateGiftCards
  }), s = _$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          refreshCart: "$[0].refreshCart",
          validationConfig: "$[0].validationConfig",
          calculateOrderDiscounts: "$[0].calculateOrderDiscounts",
          calculateDelivery: "$[0].calculateDelivery",
          calculateAdditionalFees: "$[0].calculateAdditionalFees",
          calculateTax: "$[0].calculateTax",
          calculateGiftCards: "$[0].calculateGiftCards"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function $$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = fe(
    Je({
      catalogItems: e?.catalogItems,
      customItems: e?.customItems
    }),
    [
      {
        transformFn: uo,
        paths: [
          { path: "catalogItems.catalogOverrideFields.image" },
          { path: "customItems.attributes.image" }
        ]
      },
      {
        transformFn: lo,
        paths: [{ path: "customItems.attributes.url" }]
      }
    ]
  ), s = v$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          catalogItems: "$[0].catalogItems",
          customItems: "$[0].customItems"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function M$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    lineItemIds: e
  }), s = y$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { lineItemIds: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["lineItemIds"]
    );
    throw r?.onError?.(a), c;
  }
}
async function L$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    lineItems: e?.lineItems
  }), s = w$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { lineItems: "$[0].lineItems" },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
async function F$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({ coupon: e }), s = E$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { coupon: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["coupon"]
    );
    throw r?.onError?.(a), c;
  }
}
async function U$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({ couponId: e }), s = I$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { couponId: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["couponId"]
    );
    throw r?.onError?.(a), c;
  }
}
async function q$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    deliveryMethod: e
  }), s = b$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { deliveryMethod: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["deliveryMethod"]
    );
    throw r?.onError?.(a), c;
  }
}
async function z$() {
  const { httpClient: e, sideEffects: t } = arguments[0], r = Je({}), i = S$(r);
  t?.onSiteCall?.();
  try {
    const s = await e.request(i);
    return t?.onSuccess?.(s), Ve(
      fe(s.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (s) {
    const a = Ze(
      s,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {},
        singleArgumentUnchanged: !1
      },
      []
    );
    throw t?.onError?.(s), a;
  }
}
async function j$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({ giftCard: e }), s = C$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { giftCard: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["giftCard"]
    );
    throw r?.onError?.(a), c;
  }
}
async function W$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    giftCardId: e
  }), s = P$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { giftCardId: "$[0]" },
        singleArgumentUnchanged: !1
      },
      ["giftCardId"]
    );
    throw r?.onError?.(a), c;
  }
}
async function B$(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = Je({
    formSubmissions: e?.formSubmissions
  }), s = T$(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Ve(
      fe(a.data, [
        {
          transformFn: tt,
          paths: [
            { path: "cart.lineItems.source.catalogOverrideFields.image" },
            { path: "cart.lineItems.attributes.image" }
          ]
        },
        {
          transformFn: rt,
          paths: [{ path: "cart.lineItems.attributes.url" }]
        },
        {
          transformFn: et,
          paths: [
            { path: "cart.deliveryInfo.address" },
            { path: "cart.paymentInfo.billingAddress" }
          ]
        }
      ])
    );
  } catch (a) {
    const c = Ze(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: { formSubmissions: "$[0].formSubmissions" },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
function H$(e) {
  return (t) => A$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function V$(e) {
  return () => O$(
    // @ts-ignore
    { httpClient: e }
  );
}
function G$(e) {
  return (t) => R$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function K$(e) {
  return () => D$(
    // @ts-ignore
    { httpClient: e }
  );
}
function Z$(e) {
  return () => x$(
    // @ts-ignore
    { httpClient: e }
  );
}
function Y$(e) {
  return (t) => N$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function J$(e) {
  return (t) => k$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function X$(e) {
  return (t) => $$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function Q$(e) {
  return (t) => M$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function eM(e) {
  return (t) => L$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function tM(e) {
  return (t) => F$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function rM(e) {
  return (t) => U$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function nM(e) {
  return (t) => q$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function iM(e) {
  return () => z$(
    // @ts-ignore
    { httpClient: e }
  );
}
function oM(e) {
  return (t) => j$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function sM(e) {
  return (t) => W$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
function aM(e) {
  return (t) => B$(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
var cM = /* @__PURE__ */ Ye(H$), uM = /* @__PURE__ */ Ye(V$), lM = /* @__PURE__ */ Ye(G$), dM = /* @__PURE__ */ Ye(K$), fM = /* @__PURE__ */ Ye(Z$), hM = /* @__PURE__ */ Ye(Y$), pM = /* @__PURE__ */ Ye(J$), mM = /* @__PURE__ */ Ye(X$), gM = /* @__PURE__ */ Ye(Q$), _M = /* @__PURE__ */ Ye(eM), vM = /* @__PURE__ */ Ye(tM), yM = /* @__PURE__ */ Ye(rM), wM = /* @__PURE__ */ Ye(nM), EM = /* @__PURE__ */ Ye(iM), IM = /* @__PURE__ */ Ye(oM), bM = /* @__PURE__ */ Ye(sM), SM = /* @__PURE__ */ Ye(aM);
const CM = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  AdditionalFeeSource: Uv,
  BalanceType: Fv,
  ChannelType: hv,
  ChargeType: Lv,
  CheckoutStage: Dv,
  DescriptionLineType: iv,
  DimensionsUnit: ov,
  DiscountScope: gv,
  DiscountSourceType: fv,
  DiscountType: _v,
  FallbackReason: $v,
  FileType: uv,
  InvalidCouponReason: Tv,
  InvalidGiftCardReason: Av,
  ItemStatus: dv,
  ItemTypePreset: av,
  JurisdictionType: xv,
  ManualCalculationReason: kv,
  NameInLineItem: Iv,
  NameInOther: Ev,
  PaymentOptionType: sv,
  PickupMethod: Mv,
  PlatformFeeChargeType: qv,
  RateType: Nv,
  RuleType: yv,
  Severity: wv,
  Source: vv,
  SubscriptionFrequency: cv,
  SuggestedFix: bv,
  TaxableAddressType: lv,
  ValidationsConfig: Ov,
  VatType: pv,
  ViolationCode: Cv,
  ViolationScope: Sv,
  ViolationSeverity: Pv,
  WebhookIdentityType: Rv,
  WeightUnit: mv,
  addCouponToCurrentCart: vM,
  addGiftCardToCurrentCart: IM,
  addLineItemsToCurrentCart: mM,
  calculateCurrentCart: hM,
  createCurrentCart: cM,
  deleteCurrentCart: dM,
  estimateCurrentCart: pM,
  getCurrentCart: uM,
  refreshCurrentCart: fM,
  removeCouponFromCurrentCart: yM,
  removeDeliveryMethodFromCurrentCart: EM,
  removeGiftCardFromCurrentCart: bM,
  removeLineItemsFromCurrentCart: gM,
  setDeliveryMethodForCurrentCart: wM,
  updateCurrentCart: lM,
  updateFormSubmissionsInCurrentCart: SM,
  updateLineItemsInCurrentCart: _M
}, Symbol.toStringTag, { value: "Module" }));
function um() {
  return `${window.location.origin}/${window.location.pathname.split("/")[1] ?? ""}`;
}
function zv(e) {
  return `${e}/_api/mcp?withSkills=true`;
}
function PM(e) {
  const t = e?.siteFeaturesConfigs?.router, r = t?.pagesMap ?? {}, i = t?.routes ?? {}, s = t?.mainPageId, a = (h) => r[h]?.pageUriSEO === `popup-${h}`, c = (h) => r[h]?.title, l = /* @__PURE__ */ new Set(), d = [], m = (h) => {
    l.has(h.path) || (l.add(h.path), d.push(h));
  };
  for (const [h, y] of Object.entries(i)) {
    const g = h.replace(/^\.\//, "");
    if (y.type === "Dynamic") {
      const S = y.pageIds?.[0];
      if (!S || !g) continue;
      const w = c(S);
      m({ path: `/${g}/[...path]`, static: !1, ...w ? { title: w } : {} });
      continue;
    }
    const v = y.pageId;
    if (!v || a(v)) continue;
    const C = v === s || g === "", P = c(v);
    m({
      path: C ? "/" : `/${g}`,
      static: !0,
      ...P ? { title: P } : {},
      ...C ? {} : { acceptsSubpath: !0 }
    });
  }
  return d.sort((h, y) => h.path === "/" ? -1 : y.path === "/" ? 1 : 0);
}
const TM = "/_api/v1/access-tokens";
function AM(e = {}) {
  const t = e.globalObject ?? globalThis, r = e.fetchFn ?? t.fetch?.bind(t), i = PM(t.viewerModel);
  return {
    kind: "site",
    ...i.length > 0 ? { sitePages: i, getSitePages: async () => i } : {},
    getVisitorToken: rm,
    // Thunderbolt's access-token function mints a fresh token on every call.
    refreshVisitorToken: rm,
    // No visitor id on the page without minting a token; msid is in the model.
    peekIdentity: () => ({
      msid: t.viewerModel?.site?.metaSiteId ?? t.wixEmbedsAPI?.getMetaSiteId?.()
    }),
    // The session Thunderbolt itself fetches has the visitor id for members
    // too, whose app tokens carry only `uid`.
    lookupIdentity: async () => {
      const a = t.viewerModel?.site?.externalBaseUrl ?? t.wixEmbedsAPI?.getExternalBaseUrl?.();
      if (!a || !r) return {};
      try {
        const c = await r(`${a}${TM}`, {
          credentials: "include"
        });
        if (!c.ok) return {};
        const { visitorId: l, metaSiteId: d } = await c.json();
        return { visitorId: l, msid: d };
      } catch {
        return {};
      }
    },
    getMcpUrl: () => zv(um()),
    navigateToPage: async (a) => {
      const c = new URL(`${um()}${a}`);
      new URLSearchParams(window.location.search).forEach((d, m) => {
        c.searchParams.has(m) || c.searchParams.set(m, d);
      }), window.location.href = c.toString();
    },
    afterCartMutation: () => Wi.ecom.refreshCart(),
    ecom: {
      refreshCart: async () => (await Wi.ecom.refreshCart(), {}),
      openSideCart: () => Wi.ecom.openSideCart(),
      navigateToCartPage: () => Wi.ecom.navigateToCartPage(),
      navigateToCheckoutPage: (a) => Wi.ecom.navigateToCheckoutPage(a),
      applyCouponCode: async (a) => {
        await nv({ couponCode: a });
      }
    }
  };
}
const OM = {
  _id: "id",
  _createdDate: "createdDate",
  _updatedDate: "updatedDate"
}, RM = {
  id: "_id",
  createdDate: "_createdDate",
  updatedDate: "_updatedDate"
};
function DM(e, t) {
  return e?.split(".").map((r) => t?.[r] ?? r).join(".");
}
const lm = "sort.fieldName";
function xM(e, t, r) {
  return (e === lm || e.endsWith(`.${lm}`)) && typeof t == "string" ? DM(t, r) : t;
}
function jv(e, t, r) {
  const i = (a) => r.includes(a), s = (a, c) => {
    if (Array.isArray(a))
      a.forEach((l) => {
        s(l, c);
      });
    else if (typeof a == "object" && a !== null) {
      const l = a;
      Object.keys(l).forEach((d) => {
        const m = c === "" ? d : `${c}.${d}`;
        if (i(m))
          return;
        const h = NM(d, t);
        h !== d && !(h in l) && (l[h] = l[d], delete l[d]), l[h] = xM(m, l[h], t), s(l[h], m);
      });
    }
  };
  return s(e, ""), e;
}
function NM(e, t) {
  let r;
  return e.includes(".") ? r = e.split(".").map((a) => t[a] ?? a).join(".") : r = t[e] ?? e, r;
}
function kM(e, t = []) {
  return jv(e, OM, t);
}
function Wv(e, t = []) {
  return jv(e, RM, t);
}
function $M(e) {
  return e ? new Date(e) : void 0;
}
function Yi(e, { path: t, isRepeated: r, isMap: i }, s) {
  const a = t.split(".");
  if (a.length === 1 && t in e)
    return e[t] = r ? e[t].map(s) : i ? Object.fromEntries(Object.entries(e[t]).map(([d, m]) => [d, s(m)])) : s(e[t]), e;
  const [c, ...l] = a;
  if (c.endsWith("{}")) {
    const d = c.slice(0, -2);
    e[d] = Object.fromEntries(Object.entries(e[d]).map(([m, h]) => [
      m,
      Yi(h, { path: l.join("."), isRepeated: r, isMap: i }, s)
    ]));
  } else Array.isArray(e[c]) ? e[c] = e[c].map((d) => Yi(d, { path: l.join("."), isRepeated: r, isMap: i }, s)) : c in e && typeof e[c] == "object" && e[c] !== null ? e[c] = Yi(e[c], { path: l.join("."), isRepeated: r, isMap: i }, s) : c === "*" && Object.keys(e).reduce((d, m) => (d[m] = Yi(e[m], { path: l.join("."), isRepeated: r, isMap: i }, s), d), e);
  return e;
}
function MM(e, t) {
  return t.reduce((r, { paths: i, transformFn: s }) => i.reduce((a, c) => Yi(a, c, s), r), e);
}
function LM(e, t = !1, r = (i) => i) {
  return () => ({
    __type: "event-definition",
    type: e,
    isDomainEvent: t,
    transformations: r
  });
}
function Rl(e) {
  return zM(e).map((t) => t.toLocaleUpperCase()).join("_");
}
const FM = /([\p{Ll}\d])(\p{Lu})/gu, UM = /(\p{Lu})([\p{Lu}][\p{Ll}])/gu, dm = "$1\0$2", qM = /[^\p{L}\d]+/giu;
function zM(e) {
  let t = e.trim();
  t = t.replace(FM, dm).replace(UM, dm), t = t.replace(qM, "\0");
  let r = 0, i = t.length;
  for (; t.charAt(r) === "\0"; )
    r++;
  if (r === i)
    return [];
  for (; t.charAt(i - 1) === "\0"; )
    i--;
  return t.slice(r, i).split(/\0/g);
}
const jM = (e) => "validationError" in (e.response?.data?.details ?? {}), WM = (e) => "applicationError" in (e.response?.data?.details ?? {}), BM = (e) => (e.response?.status ?? -1) >= 400 && (e.response?.status ?? -1) < 500;
function HM(e, t = {
  explicitPathsToArguments: {},
  spreadPathsToArguments: {},
  singleArgumentUnchanged: !1
}, r = []) {
  if (typeof e != "object" || e === null)
    throw e;
  if (jM(e))
    return VM(e, t, r);
  if (WM(e))
    return GM(e);
  if (BM(e)) {
    const i = e.response?.status, s = e.response?.statusText ?? "UNKNOWN", a = e.response?.data?.message ?? s, c = {
      applicationError: {
        description: s,
        code: Rl(s),
        data: {}
      },
      requestId: e.requestId
    };
    return ya(e, {
      message: JSON.stringify({
        message: a,
        details: c
      }, null, 2),
      extraProperties: {
        details: c,
        status: i
      }
    });
  }
  return KM(e);
}
const VM = (e, t, r) => {
  const i = e.response?.data, s = e.requestId, { fieldViolations: a } = i.details.validationError, c = ZM(t, a, r)?.sort((m, h) => m.field < h.field ? -1 : 1), l = `INVALID_ARGUMENT: ${c?.map(({ field: m, description: h }) => `"${m}" ${h}`)?.join(", ")}`, d = {
    validationError: { fieldViolations: c },
    requestId: s
  };
  return ya(e, {
    message: JSON.stringify({ message: l, details: d }, null, 2),
    extraProperties: {
      details: d,
      status: e.response?.status,
      requestId: s
    }
  });
}, ya = (e, { message: t, extraProperties: r }) => Object.assign(e, {
  ...r,
  message: t
}), GM = (e) => {
  const t = e.response?.status, r = e.response?.statusText ?? "UNKNOWN", i = e.response?.data?.message ?? r, s = e.response?.data?.details?.applicationError?.description ?? r, a = e.response?.data?.details?.applicationError?.code ?? Rl(r), c = e.response?.data?.details?.applicationError?.data ?? {}, l = i === s ? i : `${i}: ${s}`, d = {
    applicationError: {
      description: s,
      code: a,
      data: c
    },
    requestId: e.requestId
  };
  return ya(e, {
    message: JSON.stringify({ message: l, details: d }, null, 2),
    extraProperties: {
      details: d,
      status: t,
      requestId: e.requestId
    }
  });
}, KM = (e) => {
  const t = e.requestId ? `System error occurred, request-id: ${e.requestId}` : `System error occurred: ${JSON.stringify(e)}`;
  return ya(e, {
    message: t,
    extraProperties: {
      requestId: e.requestId,
      status: e.response?.status,
      code: Rl(e.response?.statusText ?? "UNKNOWN"),
      ...!e.response && {
        runtimeError: e
      }
    }
  });
}, ZM = ({ spreadPathsToArguments: e, explicitPathsToArguments: t, singleArgumentUnchanged: r }, i, s) => {
  const a = {
    ...e,
    ...t
  }, c = Object.keys(a);
  return i?.filter((l) => !i.some((m) => m.field.length > l.field.length && m.field.startsWith(l.field) && c.includes(m.field))).map((l) => {
    const d = t[l.field];
    if (d)
      return {
        ...l,
        field: fm(d, s)
      };
    const m = c?.sort((h, y) => y.length - h.length)?.find((h) => l.field.startsWith(h));
    if (m) {
      const h = a[m];
      if (h)
        return {
          ...l,
          field: l.field.replace(m, fm(h, s))
        };
    }
    return r ? {
      ...l,
      field: `${s[0]}.${l.field}`
    } : l;
  });
}, fm = (e, t) => {
  const r = YM(e);
  return r !== null && typeof r < "u" ? e.replace(`$[${r}]`, t[r]) : e;
}, YM = (e) => {
  const t = e.match(/\$\[(?<argIndex>\d+)\]/);
  return t && t.groups && Number(t.groups.argIndex);
};
function Bv() {
  const e = typeof $wixContext < "u" && $wixContext.initWixModules ? $wixContext.initWixModules : typeof globalThis.__wix_context__ < "u" && globalThis.__wix_context__.initWixModules ? globalThis.__wix_context__.initWixModules : void 0;
  if (e)
    return {
      // @ts-expect-error
      initWixModules(i, s) {
        return du(() => e(i, s));
      },
      fetchWithAuth() {
        throw new Error("fetchWithAuth is not available in this context");
      },
      graphql() {
        throw new Error("graphql is not available in this context");
      }
    };
  const t = typeof $wixContext < "u" ? $wixContext.client : typeof qr.client < "u" ? qr.client : typeof globalThis.__wix_context__ < "u" ? globalThis.__wix_context__.client : void 0, r = typeof $wixContext < "u" ? $wixContext.elevatedClient : typeof qr.elevatedClient < "u" ? qr.elevatedClient : typeof globalThis.__wix_context__ < "u" ? globalThis.__wix_context__.elevatedClient : void 0;
  if (!(!t && !r))
    return {
      initWixModules(i, s) {
        if (s) {
          if (!r)
            throw new Error("An elevated client is required to use elevated modules. Make sure to initialize the Wix context with an elevated client before using elevated SDK modules");
          return du(() => r.use(i));
        }
        if (!t)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return du(() => t.use(i));
      },
      fetchWithAuth: (i, s) => {
        if (!t)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return t.fetchWithAuth(i, s);
      },
      getAuth() {
        if (!t)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return t.auth;
      },
      async graphql(i, s, a) {
        if (!t)
          throw new Error("Wix context is not available. Make sure to initialize the Wix context before using SDK modules");
        return t.graphql(i, s, a);
      }
    };
}
function du(e) {
  const t = globalThis.__wix_context__, r = {
    client: qr.client,
    elevatedClient: qr.elevatedClient
  };
  let i;
  globalThis.__wix_context__ = void 0, qr.client = void 0, qr.elevatedClient = void 0, typeof $wixContext < "u" && (i = {
    client: $wixContext?.client,
    elevatedClient: $wixContext?.elevatedClient
  }, delete $wixContext.client, delete $wixContext.elevatedClient);
  try {
    return e();
  } finally {
    globalThis.__wix_context__ = t, qr.client = r.client, qr.elevatedClient = r.elevatedClient, typeof $wixContext < "u" && ($wixContext.client = i.client, $wixContext.elevatedClient = i.elevatedClient);
  }
}
function JM(e, t) {
  return ((...r) => {
    const i = Bv();
    return i ? i.initWixModules(e, t).apply(void 0, r) : e.apply(void 0, r);
  });
}
function XM(e) {
  const t = ((...r) => {
    const i = Bv();
    return i ? i.initWixModules(e).apply(void 0, r) : () => ({
      slug: e.type
    });
  });
  return t.__type = e.__type, t.type = e.type, t.isDomainEvent = e.isDomainEvent, t.transformations = e.transformations, t;
}
function QM(e, t = !1) {
  return JM(e, t);
}
function eL(e) {
  const t = lL(e.host), r = fL(t, e.domainToMappings), i = vL(e.protoPath, e.data || {});
  return EL(i, r);
}
const tL = ["wix.com", "editorx.com"], rL = "_", hm = "*.", nL = new RegExp(`\\.(${tL.join("|")})$`), iL = [
  "42.wixprod.net",
  "uw2-edt-1.wixprod.net",
  "virginia-edt.wixprod.net"
], oL = {
  // payments.base44.com runs customised Business Manager, which needs to work exactly the same as normal BM on manage.wix.com
  "payments.base44.com": "manage.wix.com",
  // https://system-kb.wixanswers.com/kb/en/article/editorx-domains-matching-to-wixcom
  "create.editorx.com": "editor.editorx.com"
}, sL = "dev.wix-code.com", aL = /{(.*)}/, cL = new RegExp(`\\.(${iL.join("|")})$`), uL = new RegExp(`.*\\.${sL}$`);
function lL(e) {
  return dL(e).replace(nL, "._base_domain_").replace(cL, "._api_base_domain_").replace(uL, "*.dev.wix-code.com");
}
function dL(e) {
  return oL[e] ?? e;
}
function fL(e, t) {
  const r = t[e];
  if (r)
    return r;
  const i = hL(e, t) ?? pL(e, t);
  if (!i) {
    if (gL(e)) {
      const a = t[_L];
      if (a)
        return a;
    }
    const s = t[rL];
    if (s)
      return s;
  }
  return i ?? [];
}
function hL(e, t) {
  return Object.entries(t).find(([r]) => {
    const [, ...i] = e.split(".");
    return i.join(".") === r;
  })?.[1];
}
function pL(e, t) {
  const r = Object.entries(t).filter(([a]) => mL(e, a)), [i] = r.sort(([a], [c]) => c.length - a.length);
  if (!i)
    return;
  const [, s] = i;
  return s;
}
function mL(e, t) {
  if (!t.startsWith(hm))
    return !1;
  const r = t.slice(hm.length - 1);
  return e.length > r.length && e.endsWith(r);
}
function gL(e) {
  return !!e.match(/\._base_domain_$/);
}
const _L = "www._base_domain_";
function vL(e, t) {
  return e.split("/").map((r) => yL(r, t)).join("/");
}
function yL(e, t) {
  const r = e.match(aL) || [], i = r[1];
  if (i) {
    const s = e.replace(r[0], "");
    return wL(t, i, e, s);
  }
  return e;
}
function wL(e, t, r, i) {
  let s = e;
  for (const a of t.split(".")) {
    if (!s)
      return r;
    s = s[a];
  }
  return `${s}${i}`;
}
function EL(e, t) {
  const r = t?.find((i) => e.startsWith(i.destPath));
  return r ? r.srcPath + e.slice(r.destPath.length) : e;
}
function IL(e) {
  return XM(e);
}
function bL(e) {
  return eL(Object.assign(e, { domainToMappings: {
    "www._base_domain_": [
      {
        srcPath: "/_api/redirects-api",
        destPath: ""
      }
    ],
    "www.wixapis.com": [
      {
        srcPath: "/_api/redirects-api",
        destPath: ""
      },
      {
        srcPath: "/redirect-session",
        destPath: ""
      },
      {
        srcPath: "/headless/v1/redirect-session",
        destPath: "/v1/redirect-session"
      }
    ],
    "*.dev.wix-code.com": [
      {
        srcPath: "/headless/v1/redirect-session",
        destPath: "/v1/redirect-session"
      }
    ],
    _: [
      {
        srcPath: "/headless/v1/redirect-session",
        destPath: "/v1/redirect-session"
      }
    ]
  } }));
}
var SL = "@wix/auto_sdk_redirects_redirects";
function CL(e) {
  function t({ host: r }) {
    return {
      entityFqdn: "wix.headless.v1.redirect_session",
      method: "POST",
      methodFqn: "wix.headless.v1.RedirectSessionService.CreateRedirectSession",
      packageName: SL,
      migrationOptions: {
        optInTransformResponse: !0
      },
      url: bL({
        protoPath: "/v1/redirect-session",
        data: e,
        host: r
      }),
      data: e
    };
  }
  return t;
}
var Hv = /* @__PURE__ */ ((e) => (e.UNDEFINED = "UNDEFINED", e.OWNER_BUSINESS = "OWNER_BUSINESS", e.OWNER_CUSTOM = "OWNER_CUSTOM", e.CUSTOM = "CUSTOM", e))(Hv || {}), Vv = /* @__PURE__ */ ((e) => (e.login = "login", e.none = "none", e.consent = "consent", e.select_account = "select_account", e))(Vv || {}), Gv = /* @__PURE__ */ ((e) => (e.ACCOUNT_INFO = "ACCOUNT_INFO", e.BOOKINGS = "BOOKINGS", e.ORDERS = "ORDERS", e.SUBSCRIPTIONS = "SUBSCRIPTIONS", e.EVENTS = "EVENTS", e))(Gv || {}), Kv = /* @__PURE__ */ ((e) => (e.UNKNOWN = "UNKNOWN", e.SUCCESS = "SUCCESS", e.NO_ACTION = "NO_ACTION", e.ERROR = "ERROR", e))(Kv || {}), Zv = /* @__PURE__ */ ((e) => (e.UNKNOWN = "UNKNOWN", e.LOGOUT = "LOGOUT", e.CHECKOUT = "CHECKOUT", e.AUTHORIZE = "AUTHORIZE", e))(Zv || {}), Yv = /* @__PURE__ */ ((e) => (e.UNKNOWN = "UNKNOWN", e.SUCCESS = "SUCCESS", e.ERROR = "ERROR", e))(Yv || {}), Jv = /* @__PURE__ */ ((e) => (e.UNKNOWN = "UNKNOWN", e.ANONYMOUS_VISITOR = "ANONYMOUS_VISITOR", e.MEMBER = "MEMBER", e.WIX_USER = "WIX_USER", e.APP = "APP", e))(Jv || {});
async function PL(e) {
  const { httpClient: t, sideEffects: r } = arguments[1], i = kM({
    bookingsCheckout: e?.bookingsCheckout,
    ecomCheckout: e?.ecomCheckout,
    eventsCheckout: e?.eventsCheckout,
    paidPlansCheckout: e?.paidPlansCheckout,
    login: e?.login,
    logout: e?.logout,
    auth: e?.auth,
    storesProduct: e?.storesProduct,
    bookingsBook: e?.bookingsBook,
    ecomOrderPaymentRequest: e?.ecomOrderPaymentRequest,
    callbacks: e?.callbacks,
    preferences: e?.preferences,
    origin: e?.origin
  }), s = CL(i);
  r?.onSiteCall?.();
  try {
    const a = await t.request(s);
    return r?.onSuccess?.(a), Wv(a.data);
  } catch (a) {
    const c = HM(
      a,
      {
        spreadPathsToArguments: {},
        explicitPathsToArguments: {
          bookingsCheckout: "$[0].bookingsCheckout",
          ecomCheckout: "$[0].ecomCheckout",
          eventsCheckout: "$[0].eventsCheckout",
          paidPlansCheckout: "$[0].paidPlansCheckout",
          login: "$[0].login",
          logout: "$[0].logout",
          auth: "$[0].auth",
          storesProduct: "$[0].storesProduct",
          bookingsBook: "$[0].bookingsBook",
          ecomOrderPaymentRequest: "$[0].ecomOrderPaymentRequest",
          callbacks: "$[0].callbacks",
          preferences: "$[0].preferences",
          origin: "$[0].origin"
        },
        singleArgumentUnchanged: !1
      },
      ["options"]
    );
    throw r?.onError?.(a), c;
  }
}
function TL(e) {
  return (t) => PL(
    t,
    // @ts-ignore
    { httpClient: e }
  );
}
var AL = /* @__PURE__ */ LM(
  "wix.headless.v1.redirect_session_created",
  !0,
  (e) => Wv(
    MM(e, [
      {
        transformFn: $M,
        paths: [{ path: "metadata.eventTime" }]
      }
    ])
  )
)(), OL = /* @__PURE__ */ QM(TL), RL = /* @__PURE__ */ IL(
  AL
);
const DL = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  AttachPagesResponseStatus: Kv,
  CallbackType: Zv,
  LocationType: Hv,
  MembersAccountSection: Gv,
  Prompt: Vv,
  Status: Yv,
  WebhookIdentityType: Jv,
  createRedirectSession: OL,
  onRedirectSessionCreated: RL
}, Symbol.toStringTag, { value: "Module" })), fu = "/_wix/pages.json", xL = 5e3, NL = 100, kL = "Wix SDK client not available. WebMCP on headless requires a Wix-managed headless project (@wix/astro), which publishes the client on the page.", $L = { currentCartV2: CM, currentCart: l$, redirects: DL };
function Xv(e = globalThis, t = 3e3) {
  return new Promise((r) => {
    if (e.document?.readyState === "complete") return r();
    const i = setTimeout(r, t);
    e.addEventListener?.(
      "load",
      () => {
        clearTimeout(i), r();
      },
      { once: !0 }
    );
  });
}
async function ML(e = {}) {
  const t = e.globalObject ?? globalThis, r = e.fetchFn ?? t.fetch?.bind(t), i = () => e.callbacks?.current ?? {};
  let s = !1;
  const a = async (f) => {
    if (!f) return;
    const { onCartChange: _ } = i();
    if (_)
      try {
        await _(f);
      } catch (b) {
        Ht("onCartChange callback threw", b);
      }
    else s || (s = !0, rr(
      "Cart changed but the site registered no onCartChange; assign window.wixWebMcp = { onCartChange } to keep your UI in sync."
    ));
  }, c = async () => {
    const { cart: f } = await h().currentCartV2.refreshCurrentCart();
    return await a(f), { cart: f };
  }, l = () => t.__wix_context__?.client;
  let d, m;
  const h = () => {
    const f = l();
    if (!f) throw new Error(kL);
    return f !== d && (d = f, m = f.use($L)), m;
  };
  let y;
  const g = () => (y ??= (async () => {
    const f = await r(`${t.location.origin}${fu}`);
    if (!f.ok)
      throw new Error(`${fu} responded with ${f.status}`);
    return (await f.json()).map((b) => ({
      path: b.path,
      static: !!b.static,
      ...b.pageIdentifier ? { pageIdentifier: b.pageIdentifier } : {},
      ...b.identifiers ? { identifiers: b.identifiers } : {}
    }));
  })().catch((f) => {
    throw y = void 0, f;
  }), y), v = async (f) => {
    const _ = new URL(f, t.location.origin);
    new URLSearchParams(t.location.search).forEach((E, A) => {
      _.searchParams.has(A) || _.searchParams.set(A, E);
    }), t.location.href = _.toString();
  }, C = async (f) => {
    const _ = h(), E = (await g().catch((U) => (Ht(`Could not load ${fu}; checkout won't link back to the cart`, U), []))).find((U) => U.path === "/cart"), { redirectSession: A } = await _.redirects.createRedirectSession({
      ecomCheckout: { checkoutId: f },
      callbacks: {
        postFlowUrl: t.location.href,
        ...E ? { cartPageUrl: new URL(E.path, t.location.origin).href } : {}
      },
      preferences: { useGenericWixPages: !0 }
    }), R = A?.fullUrl;
    if (!R)
      throw new Error("Redirects API returned no checkout URL");
    t.location.href = R;
  }, P = async () => {
    const f = Date.now() + (e.tokenTimeoutMs ?? xL);
    let _ = l();
    for (; !_ && Date.now() < f; )
      await new Promise((b) => setTimeout(b, NL)), _ = l();
    return _;
  }, S = async () => uk((await P())?.auth, e.tokenTimeoutMs);
  return {
    kind: "headless",
    getVisitorToken: S,
    refreshVisitorToken: async () => {
      const f = l()?.auth;
      if (f) {
        if (f.generateVisitorTokens)
          try {
            const _ = f.getTokens?.().refreshToken, b = await f.generateVisitorTokens(
              _?.value ? { refreshToken: _ } : void 0
            );
            f.setTokens?.(b);
            const E = await S();
            return rr(`Visitor token regenerated; ${P_(E)}`), E;
          } catch (_) {
            Ht("Failed to regenerate visitor token", _);
            return;
          }
        return S();
      }
    },
    // The token the OAuth strategy already holds; reading it never fetches.
    peekIdentity: () => {
      try {
        const f = l()?.auth.getTokens?.().accessToken?.value;
        return { visitorId: S_(f), msid: C_(f) };
      } catch {
        return {};
      }
    },
    getMcpUrl: () => zv(t.location.origin),
    navigateToPage: v,
    getSitePages: g,
    // Only worth a round-trip when the site can show the result.
    afterCartMutation: async () => {
      i().onCartChange && await c();
    },
    ecom: {
      refreshCart: c,
      applyCouponCode: async (f) => {
        await h().currentCart.updateCurrentCart({ couponCode: f }), i().onCartChange && await c();
      },
      navigateToCheckoutPage: C
    }
  };
}
function LL(e = globalThis) {
  return !!e.__wix_context__?.client;
}
var Qr = {}, vn = {}, Ur = {}, pm;
function Dl() {
  if (pm) return Ur;
  pm = 1;
  var e = typeof Symbol == "function" && typeof Symbol.iterator == "symbol" ? function(g) {
    return typeof g;
  } : function(g) {
    return g && typeof Symbol == "function" && g.constructor === Symbol && g !== Symbol.prototype ? "symbol" : typeof g;
  };
  function t(g, v) {
    if (!(g instanceof v))
      throw new TypeError("Cannot call a class as a function");
  }
  function r(g, v) {
    if (!g)
      throw new ReferenceError("this hasn't been initialised - super() hasn't been called");
    return v && (typeof v == "object" || typeof v == "function") ? v : g;
  }
  function i(g, v) {
    if (typeof v != "function" && v !== null)
      throw new TypeError("Super expression must either be null or a function, not " + typeof v);
    g.prototype = Object.create(v && v.prototype, { constructor: { value: g, enumerable: !1, writable: !0, configurable: !0 } }), v && (Object.setPrototypeOf ? Object.setPrototypeOf(g, v) : g.__proto__ = v);
  }
  var s = (function(g) {
    i(v, g);
    function v(C) {
      t(this, v);
      var P = r(this, (v.__proto__ || Object.getPrototypeOf(v)).call(this, C));
      return P.name = P.constructor.name, P;
    }
    return v;
  })(Error);
  function a(g, v) {
    if (g === void 0)
      throw new s(v);
  }
  function c(g, v) {
    if (g !== void 0 && ((typeof g > "u" ? "undefined" : e(g)) !== "object" || Array.isArray(g) || g === null))
      throw new s(v);
  }
  function l(g, v) {
    if (!g)
      throw new s(v);
  }
  function d(g, v) {
    if (g !== void 0 && typeof g != "function")
      throw new s(v);
  }
  function m(g, v) {
    if (g !== void 0 && typeof g != "boolean")
      throw new s(v);
  }
  function h(g, v) {
    if (g !== void 0 && typeof g != "number")
      throw new s(v);
  }
  function y(g, v) {
    if (typeof Array.isArray == "function") {
      if (!Array.isArray(g))
        throw new s(v);
    } else if (Object.prototype.toString.call(g) !== "[object Array]")
      throw new s(v);
  }
  return Ur.defined = a, Ur.object = c, Ur.ok = l, Ur.func = d, Ur.boolean = m, Ur.number = h, Ur.array = y, Ur.AssertionError = s, Ur;
}
var Bs = {}, mm;
function FL() {
  return mm || (mm = 1, Bs.mapValues = function(e, t) {
    return e ? Object.keys(e).reduce(function(r, i) {
      return r[i] = t(e[i], i, e), r;
    }, {}) : {};
  }, Bs.filterValues = function(e, t) {
    return e ? Object.keys(e).reduce(function(r, i) {
      var s = t(e[i], i, e);
      return s && (r[i] = e[i]), r;
    }, {}) : {};
  }), Bs;
}
var Hs = {}, gm;
function UL() {
  return gm || (gm = 1, Hs.timedPromise = function(e, t) {
    var r = t.message, i = t.timeout, s = new Promise(function(a, c) {
      setTimeout(c, i, r ? "Timeout: " + r : "Timeout");
    });
    return Promise.race([e, s]);
  }, Hs.allAsObject = function(e) {
    var t = Object.keys(e);
    return Promise.all(t.map(function(r) {
      return e[r];
    })).then(function(r) {
      return r.reduce(function(i, s, a) {
        return i[t[a]] = s, i;
      }, {});
    });
  }), Hs;
}
var hu, _m;
function qL() {
  return _m || (_m = 1, hu = {
    error: function() {
      if (console && console.error) {
        var t;
        (t = console).error.apply(t, arguments);
      }
    }
  }), hu;
}
var pu, vm;
function zL() {
  if (vm) return pu;
  vm = 1;
  function e(t, r, i) {
    var s = void 0;
    return function() {
      var a = this, c = arguments, l = function() {
        s = null, i || t.apply(a, c);
      }, d = i && !s;
      clearTimeout(s), s = setTimeout(l, r), d && t.apply(a, c);
    };
  }
  return pu = e, pu;
}
var mu, ym;
function jL() {
  if (ym) return mu;
  ym = 1;
  function e(t, r) {
    var i = void 0;
    return function() {
      for (var s = arguments.length, a = Array(s), c = 0; c < s; c++)
        a[c] = arguments[c];
      i || (i = setTimeout(function() {
        t.apply(void 0, a), i = null;
      }, r));
    };
  }
  return mu = e, mu;
}
var gu, wm;
function xl() {
  if (wm) return gu;
  wm = 1;
  var e = /* @__PURE__ */ (function() {
    function h(y, g) {
      for (var v = 0; v < g.length; v++) {
        var C = g[v];
        C.enumerable = C.enumerable || !1, C.configurable = !0, "value" in C && (C.writable = !0), Object.defineProperty(y, C.key, C);
      }
    }
    return function(y, g, v) {
      return g && h(y.prototype, g), v && h(y, v), y;
    };
  })(), t = /* @__PURE__ */ (function() {
    function h(y, g) {
      var v = [], C = !0, P = !1, S = void 0;
      try {
        for (var w = y[Symbol.iterator](), f; !(C = (f = w.next()).done) && (v.push(f.value), !(g && v.length === g)); C = !0)
          ;
      } catch (_) {
        P = !0, S = _;
      } finally {
        try {
          !C && w.return && w.return();
        } finally {
          if (P) throw S;
        }
      }
      return v;
    }
    return function(y, g) {
      if (Array.isArray(y))
        return y;
      if (Symbol.iterator in Object(y))
        return h(y, g);
      throw new TypeError("Invalid attempt to destructure non-iterable instance");
    };
  })(), r = Object.assign || function(h) {
    for (var y = 1; y < arguments.length; y++) {
      var g = arguments[y];
      for (var v in g)
        Object.prototype.hasOwnProperty.call(g, v) && (h[v] = g[v]);
    }
    return h;
  };
  function i(h, y) {
    if (!(h instanceof y))
      throw new TypeError("Cannot call a class as a function");
  }
  var s = zL(), a = jL(), c = function(y, g, v) {
    return {
      dt: Date.now() - v,
      f: y,
      context: g
    };
  }, l = function(y, g) {
    return {
      dt: Date.now() - g,
      e: y,
      g: {}
    };
  }, d = function(y) {
    var g = {}, v = y.e.length, C = y.e.map(function(S) {
      var w = Object.keys(S.f).map(function(f) {
        var _ = S.f[f], b = f + "|" + _;
        return g[b] = g[b] || 0, g[b]++, [f, _, b];
      });
      return r({}, S, {
        f: w
      });
    }), P = {};
    return C = C.map(function(S) {
      var w = S.f.reduce(function(f, _) {
        var b = t(_, 3), E = b[0], A = b[1], R = b[2];
        return g[R] === v ? P[E] = A : f[E] = A, f;
      }, {});
      return r({}, S, {
        f: w
      });
    }), r({}, y, {
      e: C,
      g: P
    });
  }, m = (function() {
    function h() {
      i(this, h), this._initilized = !1;
    }
    return e(h, [{
      key: "_reset",
      value: function() {
        var g = this;
        this._startTime = Date.now(), this._resolve = null, this._promise = new Promise(function(v) {
          return g._resolve = v;
        });
      }
    }, {
      key: "init",
      value: function(g, v) {
        var C = this, P = g.delayMs, S = g.maxBatchSize, w = g.useThrottle, f = g.optimizeBatch;
        this._initilized || (this._maxBatchSize = S, this._optimizeBatch = f, this._queue = [], this._flushHandler = v, this._flushDebounced = w ? a(function() {
          return C.flush();
        }, P) : s(function() {
          return C.flush();
        }, P), this._initilized = !0, this._reset());
      }
    }, {
      key: "flush",
      value: function() {
        if (!this._queue.length)
          return Promise.resolve();
        var g = this._queue.splice(0, this._queue.length), v = this._resolve, C = this._startTime;
        this._reset();
        var P = l(g, C);
        return this._optimizeBatch && (P = d(P)), this._flushHandler(P).then(v);
      }
    }, {
      key: "feed",
      value: function(g, v) {
        return this._queue.push(c(g, v, this._startTime)), this._queue.length === this._maxBatchSize ? this.flush() : (this._flushDebounced(), this._promise);
      }
    }]), h;
  })();
  return gu = m, gu;
}
var _u, Em;
function WL() {
  if (Em) return _u;
  Em = 1;
  var e = {
    functional: !0,
    analytics: !0,
    __default: !0
  }, t = function(a) {
    return typeof a == "function" && a() || e;
  }, r = function(a) {
    return a.functional === !1 || a.analytics === !1;
  }, i = function(a, c) {
    return c === "essential" ? !1 : c === "functional" || c === "analytics" ? a[c] === !1 : r(a);
  };
  return _u = {
    shouldMuteNonEssentials: r,
    shouldMuteByCategory: i,
    getPolicy: t
  }, _u;
}
var vu, Im;
function Qv() {
  if (Im) return vu;
  Im = 1;
  var e = Object.assign || function(S) {
    for (var w = 1; w < arguments.length; w++) {
      var f = arguments[w];
      for (var _ in f)
        Object.prototype.hasOwnProperty.call(f, _) && (S[_] = f[_]);
    }
    return S;
  }, t = /* @__PURE__ */ (function() {
    function S(w, f) {
      for (var _ = 0; _ < f.length; _++) {
        var b = f[_];
        b.enumerable = b.enumerable || !1, b.configurable = !0, "value" in b && (b.writable = !0), Object.defineProperty(w, b.key, b);
      }
    }
    return function(w, f, _) {
      return f && S(w.prototype, f), _ && S(w, _), w;
    };
  })();
  function r(S, w) {
    var f = {};
    for (var _ in S)
      w.indexOf(_) >= 0 || Object.prototype.hasOwnProperty.call(S, _) && (f[_] = S[_]);
    return f;
  }
  function i(S, w) {
    if (!(S instanceof w))
      throw new TypeError("Cannot call a class as a function");
  }
  var s = Dl(), a = FL(), c = a.mapValues, l = a.filterValues, d = UL(), m = qL(), h = xl(), y = WL(), g = y.shouldMuteByCategory, v = y.shouldMuteNonEssentials, C = y.getPolicy, P = (function() {
    function S(w, f) {
      i(this, S), this._publishers = w.publishers, this._validators = w.validators || [], this._defaults = w.defaults, this._ownDefaults = {}, this._events = w.events || {}, this._context = f || {}, this._defaultValueTimeout = w.defaultValueTimeout || 5e3, this._defaultContinueOnFail = w.defaultContinueOnFail || !1, this._onPublisherFailHandler = w.onPublisherFailHandler || S._defaultPublisherFailHandler, this._isMuted = w.isMuted || function() {
        return !1;
      }, this._eventTransformer = w.eventTransformer || function(_) {
        return _;
      }, this._payloadTransformer = w.payloadTransformer || function(_) {
        return _;
      }, this._consentPolicyGetter = w.consentPolicyGetter || function() {
        return null;
      }, this._nonEssentialDefaults = w.nonEssentialDefaults || {}, this._maxBatchSize = w.maxBatchSize || 100, this._globalBatchQueue = w.globalBatchQueue;
    }
    return t(S, [{
      key: "report",
      value: function(f) {
        s.defined(f, "Data must be provided"), s.object(f, "Data must be an object");
        var _ = f.src, b = f.evid, E = f.params, A = r(f, ["src", "evid", "params"]);
        return this.log(e({ src: _, evid: b }, E), A);
      }
    }, {
      key: "log",
      value: function(f, _, b) {
        var E = this;
        s.defined(f, "Event object or event key must be provided.");
        var A = this._extractEventAndContext(f, _, b), R = A.event, U = A.context, Y = C(this._consentPolicyGetter), Q = e({}, this._context, U);
        if (this._isMuted() || g(Y, Q.category))
          return Promise.resolve();
        if (Q.useBatch) {
          var K = this._initQueue(Q, Y), re = function(_e) {
            var qe = E._eventTransformer(_e, Q);
            return K.feed(qe, Q);
          };
          if (this._globalBatchQueue)
            return this._getDefaults(this._defaults).then(function(se) {
              var _e = e({}, se, E._getDynamicNonEssentialDefaults(Y), E._getStaticNonEssentialDefaults(Y), R, E._getPolicyFields(Y, Q.category));
              return re(_e);
            });
          var ie = e({}, this._getDynamicDefaults(this._defaults), this._getDynamicNonEssentialDefaults(Y), R, this._getPolicyFields(Y, Q.category));
          return re(ie);
        }
        return this._getDefaults(this._defaults).then(function(se) {
          var _e = Object.assign(se, E._getDynamicNonEssentialDefaults(Y), E._getStaticNonEssentialDefaults(Y), R, E._getPolicyFields(Y, Q.category)), qe = E._validators.length === 0 ? !0 : E._validators.some(function(Pe) {
            return Pe.match(_e) && (Pe.execute(_e) || !0);
          });
          if (!qe)
            throw new Error("No validator accepted the event. Source: " + _e.src + " Evid: " + (_e.evid || _e.evtId));
          var Ge = E._eventTransformer(_e, Q);
          return Ge = E._payloadTransformer(Ge, Q), E._send(Ge, Q);
        });
      }
    }, {
      key: "flush",
      value: function() {
        return this._queue ? this._queue.flush() : Promise.resolve();
      }
    }, {
      key: "updateDefaults",
      value: function(f) {
        return s.defined(f, "Defaults must be provided"), s.object(f, "Defaults must be an object"), Object.assign(this._ownDefaults, f), this;
      }
    }, {
      key: "_send",
      value: function(f) {
        var _ = this, b = arguments.length > 1 && arguments[1] !== void 0 ? arguments[1] : {};
        return Promise.all(this._publishers.map(function(E) {
          var A = e({}, f);
          return Promise.resolve().then(function() {
            return E(A, b);
          }).catch(function(R) {
            return _._onPublisherFailHandler(R, {
              publisherName: E.name,
              payload: f
            });
          });
        })).then(function() {
        });
      }
    }, {
      key: "_extractEventAndContext",
      value: function(f, _, b) {
        var E = void 0, A = {};
        if (typeof f != "string")
          E = f, A = _ || A;
        else {
          if (E = this._events[f], !E)
            throw new s.AssertionError("Event with key '" + f + "' not found in event map.");
          _ && (E = e({}, E, _), A = b || A);
        }
        return { event: E, context: A };
      }
    }, {
      key: "_initQueue",
      value: function(f, _) {
        var b = this;
        if (this._queue)
          return this._queue;
        this._queue = this._globalBatchQueue || new h();
        var E = function(R) {
          b._globalBatchQueue || (R.g = Object.assign(b._getStaticDefaults(b._defaults), b._getStaticNonEssentialDefaults(_)));
          var U = b._payloadTransformer(R, f);
          return b._send(U, f);
        };
        return this._queue.init({
          delayMs: f.useBatch === !0 ? 300 : f.useBatch,
          maxBatchSize: this._maxBatchSize,
          useThrottle: !!this._globalBatchQueue,
          optimizeBatch: !!this._globalBatchQueue
        }, E), this._queue;
      }
    }, {
      key: "_handleDefaultsError",
      value: function(f) {
        return this._defaultContinueOnFail ? (m.error(f), null) : Promise.reject(f);
      }
    }, {
      key: "_getDynamicNonEssentialDefaults",
      value: function(f) {
        if (!v(f))
          return this._getDynamicDefaults(this._nonEssentialDefaults);
      }
    }, {
      key: "_getStaticNonEssentialDefaults",
      value: function(f) {
        if (!v(f))
          return this._getStaticDefaults(this._nonEssentialDefaults);
      }
    }, {
      key: "_withOwnDefaults",
      value: function(f) {
        return Object.assign({}, f, this._ownDefaults);
      }
    }, {
      key: "_getDynamicDefaults",
      value: function(f) {
        f = this._withOwnDefaults(f);
        var _ = l(f, function(b) {
          return typeof b == "function";
        });
        return c(_, function(b) {
          return b();
        });
      }
    }, {
      key: "_getStaticDefaults",
      value: function(f) {
        f = this._withOwnDefaults(f);
        var _ = l(f, function(b) {
          return typeof b != "function";
        });
        return _;
      }
    }, {
      key: "_getDefaults",
      value: function(f) {
        var _ = this;
        if (f = this._withOwnDefaults(f), !f)
          return Promise.resolve({});
        var b = c(f, function(E, A) {
          if (typeof E == "function")
            try {
              E = E();
            } catch (R) {
              return _._handleDefaultsError(R);
            }
          return E && typeof E.then == "function" ? d.timedPromise(E, {
            message: "Cannot get default value '" + A + " for BI Event'",
            timeout: _._defaultValueTimeout
          }).catch(function(R) {
            return _._handleDefaultsError(R);
          }) : E;
        });
        return d.allAsObject(b);
      }
    }, {
      key: "_encodePolicyValue",
      value: function(f, _) {
        return f ? typeof f[_] == "boolean" ? f[_] ? 1 : 0 : f[_] : 1;
      }
    }, {
      key: "_getPolicyFields",
      value: function(f, _) {
        return {
          _isca: this._encodePolicyValue(f, "analytics"),
          _iscf: this._encodePolicyValue(f, "functional"),
          _ispd: f.__default ? 1 : 0,
          _ise: _ === "essential" ? 1 : 0
        };
      }
    }], [{
      key: "_defaultPublisherFailHandler",
      value: function(f, _) {
        var b = _.publisherName;
        return b;
      }
    }]), S;
  })();
  return vu = P, vu;
}
var yu, bm;
function ey() {
  if (bm) return yu;
  bm = 1;
  var e = /* @__PURE__ */ (function() {
    function s(a, c) {
      for (var l = 0; l < c.length; l++) {
        var d = c[l];
        d.enumerable = d.enumerable || !1, d.configurable = !0, "value" in d && (d.writable = !0), Object.defineProperty(a, d.key, d);
      }
    }
    return function(a, c, l) {
      return c && s(a.prototype, c), l && s(a, l), a;
    };
  })();
  function t(s, a) {
    if (!(s instanceof a))
      throw new TypeError("Cannot call a class as a function");
  }
  var r = Dl(), i = (function() {
    function s() {
      t(this, s), this.reset();
    }
    return e(s, [{
      key: "reset",
      value: function() {
        this._handlers = [];
      }
    }, {
      key: "onLoggerCreated",
      value: function(c) {
        var l = this;
        return r.defined(c, "Handler must be provided."), r.func(c, "Handler must be a function."), this._handlers.push(c), function() {
          var d = l._handlers.indexOf(c);
          d !== -1 && l._handlers.splice(d, 1);
        };
      }
    }, {
      key: "notifyLoggerCreated",
      value: function(c) {
        this._handlers.forEach(function(l) {
          return l(c);
        });
      }
    }]), s;
  })();
  return yu = {
    manager: new i(),
    BiLoggerManager: i
  }, yu;
}
var wu, Sm;
function BL() {
  if (Sm) return wu;
  Sm = 1;
  var e = typeof Symbol == "function" && typeof Symbol.iterator == "symbol" ? function(d) {
    return typeof d;
  } : function(d) {
    return d && typeof Symbol == "function" && d.constructor === Symbol && d !== Symbol.prototype ? "symbol" : typeof d;
  }, t = /* @__PURE__ */ (function() {
    function d(m, h) {
      for (var y = 0; y < h.length; y++) {
        var g = h[y];
        g.enumerable = g.enumerable || !1, g.configurable = !0, "value" in g && (g.writable = !0), Object.defineProperty(m, g.key, g);
      }
    }
    return function(m, h, y) {
      return h && d(m.prototype, h), y && d(m, y), m;
    };
  })();
  function r(d, m) {
    if (!(d instanceof m))
      throw new TypeError("Cannot call a class as a function");
  }
  var i = Dl(), s = Qv(), a = ey(), c = xl(), l = (function() {
    function d() {
      r(this, d), this._publishers = [], this._validators = [], this._defaults = {}, this._nonEssentialDefaults = {}, this._events = {}, this._isMuted = !1, this._eventTransformer = null, this._payloadTransformer = null, this._consentPolicyGetter = null, this._maxBatchSize = null, this._batchQueue = null;
    }
    return t(d, [{
      key: "addPublisher",
      value: function(h) {
        return i.defined(h, "Publisher must be provided"), i.ok(typeof h == "function", "Expected a publisher function"), this._publishers.push(h), this;
      }
    }, {
      key: "addValidator",
      value: function(h) {
        return i.defined(h, "Validator must be provided"), i.ok((typeof h > "u" ? "undefined" : e(h)) === "object" && h, "Expected a validator object"), i.ok(h.execute && h.match, "Provided validator does not match the interface"), this._validators.push(h), this;
      }
    }, {
      key: "setDefaults",
      value: function(h) {
        return i.defined(h, "Defaults must be provided"), i.object(h, "Defaults must be an object"), this._defaults = h, this;
      }
    }, {
      key: "updateDefaults",
      value: function(h) {
        return i.defined(h, "Defaults must be provided"), i.object(h, "Defaults must be an object"), Object.assign(this._defaults, h), this;
      }
    }, {
      key: "updateNonEssentialDefaults",
      value: function(h) {
        return i.defined(h, "Non-essential Defaults must be provided"), i.object(h, "Non-essential Defaults must be an object"), Object.assign(this._nonEssentialDefaults, h), this;
      }
    }, {
      key: "setEvents",
      value: function(h) {
        return i.defined(h, "Events must be provided"), i.object(h, "Events must be an object"), this._events = h, this;
      }
    }, {
      key: "setDefaultValueTimeout",
      value: function(h) {
        return i.defined(h, "Default Value Timeout must be provided"), this._defaultValueTimeout = h, this;
      }
    }, {
      key: "setDefaultContinueOnFail",
      value: function(h) {
        return i.defined(h, "Default Continue On Fail must be provided"), this._defaultContinueOnFail = h, this;
      }
    }, {
      key: "setPublisherFailHandler",
      value: function(h) {
        return i.defined(h, "Publisher Fail Handler must be provided"), this._onPublisherFailHandler = h, this;
      }
    }, {
      key: "setMuted",
      value: function(h) {
        return i.defined(h, "Is Muted must be provided"), i.boolean(h, "Is Muted must be a boolean"), this._isMuted = h, this;
      }
    }, {
      key: "setMaxBatchSize",
      value: function(h) {
        return i.defined(h, "Max Batch Size must be provided"), i.number(h, "Max Batch Size must be a number"), i.ok(h > 0, "Max Batch Size must be higher than 0"), this._maxBatchSize = h, this;
      }
    }, {
      key: "setGlobalBatchQueue",
      value: function(h) {
        return i.defined(h, "Global Batch Queue must be provided"), i.ok(h instanceof c, "Global Batch Queue must be an instance of BatchQueue"), this._globalBatchQueue = h, this;
      }
    }, {
      key: "withEventTransformer",
      value: function(h) {
        return i.defined(h, "Event Transformer must be provided"), i.func(h, "Event Transformer must be a function"), this._eventTransformer = h, this;
      }
    }, {
      key: "withPayloadTransformer",
      value: function(h) {
        return i.defined(h, "Payload Transformer must be provided"), i.func(h, "Payload Transformer must be a function"), this._payloadTransformer = h, this;
      }
    }, {
      key: "withConsentPolicyGetter",
      value: function(h) {
        return i.defined(h, "Consent Policy Getter must be provided"), i.func(h, "Consent Policy Getter must be a function"), this._consentPolicyGetter = h, this;
      }
    }, {
      key: "logger",
      value: function(h) {
        var y = this, g = new s({
          publishers: this._publishers,
          validators: this._validators,
          defaults: this._defaults,
          events: this._events,
          defaultValueTimeout: this._defaultValueTimeout,
          defaultContinueOnFail: this._defaultContinueOnFail,
          onPublisherFailHandler: this._onPublisherFailHandler,
          isMuted: function() {
            return y._isMuted;
          },
          eventTransformer: this._eventTransformer,
          payloadTransformer: this._payloadTransformer,
          consentPolicyGetter: this._consentPolicyGetter,
          nonEssentialDefaults: this._nonEssentialDefaults,
          maxBatchSize: this._maxBatchSize,
          globalBatchQueue: this._globalBatchQueue
        }, h);
        return a.manager.notifyLoggerCreated(g), g;
      }
    }]), d;
  })();
  return wu = l, wu;
}
var Cm;
function ty() {
  if (Cm) return vn;
  Cm = 1;
  var e = BL(), t = Qv(), r = ey(), i = xl();
  return vn.BiLoggerFactory = e, vn.BiLogger = t, vn.BiLoggerManager = r.BiLoggerManager, vn.factory = function() {
    return new e();
  }, vn.manager = r.manager, vn.createBatchQueue = function() {
    return new i();
  }, vn;
}
var Bi = {}, Nr = {}, fr = {}, Pm;
function wa() {
  if (Pm) return fr;
  Pm = 1, Object.defineProperty(fr, "__esModule", { value: !0 }), fr.readCookie = fr.sendBeacon = fr.getWindowSize = fr.getDesktopSize = fr.now = void 0;
  var e = Ea();
  function t() {
    return typeof performance < "u" && performance && performance.now ? performance.now() : -1;
  }
  fr.now = t;
  function r(c) {
    var l = c.screen && c.screen.width || 0, d = c.screen && c.screen.height || 0;
    return "".concat(l, "x").concat(d);
  }
  fr.getDesktopSize = r;
  function i(c) {
    var l = 0, d = 0;
    return c.innerWidth ? (l = c.innerWidth, d = c.innerHeight) : c.document && (c.document.documentElement && c.document.documentElement.clientWidth ? (l = c.document.documentElement.clientWidth, d = c.document.documentElement.clientHeight) : c.document.body && c.document.body.clientWidth && (l = c.document.body.clientWidth, d = c.document.body.clientHeight)), "".concat(l, "x").concat(d);
  }
  fr.getWindowSize = i;
  function s(c, l) {
    return typeof navigator > "u" || !navigator || !navigator.sendBeacon ? !1 : navigator.sendBeacon(c, l);
  }
  fr.sendBeacon = s;
  function a(c) {
    if ((0, e.isDataProtocol)() || typeof document > "u")
      return null;
    if (window.__ENABLE_COOKIE_READ_OPTIMIZATION__ && window.__BI_cookie_cache && window.__BI_cookie_cache[c] !== void 0)
      return window.__BI_cookie_cache[c];
    for (var l = document.cookie.split(";"), d = 0, m = l; d < m.length; d++) {
      for (var h = m[d], y = h.split("="), g = y[0], v = y[1]; g[0] === " "; )
        g = g.substr(1);
      if (g === c)
        return window.__ENABLE_COOKIE_READ_OPTIMIZATION__ && (window.__BI_cookie_cache || (window.__BI_cookie_cache = {}), window.__BI_cookie_cache[c] = v), v;
    }
    return "";
  }
  return fr.readCookie = a, fr;
}
var kt = {}, Eu = {}, Tm;
function Nl() {
  return Tm || (Tm = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.DefaultCommonConfig = e.BrandToDomainMap = e.BrandToHostMap = e.HeadlessHost = e.DefaultScreenResolution = e.DefaultBrand = e.EventContextMap = e.BackofficeDomains = e.LoggerVersion = void 0, e.LoggerVersion = "2.0.987|C", e.BackofficeDomains = [".wix.com", ".editorx.com"], (function(t) {
      t.msid = "_msid", t.clientId = "_client_id", t.uuid = "_uuid", t.visitorId = "_visitorId", t.siteMemberId = "_siteMemberId", t.brandId = "_brandId", t.siteBranchId = "_siteBranchId", t.screenResolution = "_sr", t.ms = "_ms", t.lv = "_lv", t.isHeadless = "_isHeadless", t.hostingPlatform = "_hostingPlatform";
    })(e.EventContextMap || (e.EventContextMap = {})), e.DefaultBrand = "wix", e.DefaultScreenResolution = "0x0", e.HeadlessHost = "VIEWER_HEADLESS", e.BrandToHostMap = {
      wix: "wix",
      editorx: "editorx",
      base44: "base44"
    }, e.BrandToDomainMap = {
      base44: /\.base44\.com$/
    }, e.DefaultCommonConfig = {
      brand: e.DefaultBrand
    };
  })(Eu)), Eu;
}
var Am;
function bn() {
  if (Am) return kt;
  Am = 1, Object.defineProperty(kt, "__esModule", { value: !0 }), kt.getGlobal = kt.getWindowIfTop = kt.isBackoffice = kt.isWebWorker = kt.getBrandByDomain = kt.getHost = kt.setHost = void 0;
  var e = Nl(), t, r;
  function i(h) {
    t = h;
  }
  kt.setHost = i;
  function s(h) {
    if (h === void 0 && (h = e.DefaultBrand), t)
      return t;
    var y = "";
    return typeof r > "u" && (r = m(function(g) {
      if (!g.location || !g.location.hostname)
        return null;
      var v = g.location.hostname.match(/\.(wix|editorx|base44)\.com$/) || [], C = v[1];
      return C || null;
    }, null)), y = r || e.BrandToHostMap[h] || e.BrandToHostMap[e.DefaultBrand], "frog.".concat(y, ".com");
  }
  kt.getHost = s;
  function a() {
    return m(function(h) {
      return !h.location || !h.location.hostname ? null : Object.keys(e.BrandToDomainMap).find(function(y) {
        return e.BrandToDomainMap[y].test(h.location.hostname);
      }) || null;
    }, null);
  }
  kt.getBrandByDomain = a;
  function c() {
    return typeof WorkerGlobalScope < "u" && self instanceof WorkerGlobalScope;
  }
  kt.isWebWorker = c;
  function l() {
    return d(function(h) {
      var y = h.document;
      return e.BackofficeDomains.some(function(g) {
        return y.location.host.indexOf(g) !== -1;
      });
    });
  }
  kt.isBackoffice = l;
  function d(h) {
    if (typeof window < "u" && window)
      try {
        return window.top === window.self ? h ? h(window) : window : null;
      } catch {
        return null;
      }
    return null;
  }
  kt.getWindowIfTop = d;
  function m(h, y) {
    return y === void 0 && (y = null), typeof self < "u" && self && h(self) || y;
  }
  return kt.getGlobal = m, kt;
}
var Om;
function Ea() {
  if (Om) return Nr;
  Om = 1, Object.defineProperty(Nr, "__esModule", { value: !0 }), Nr.guid = Nr.isDataProtocol = Nr.buildBiUrl = Nr.getCookies = void 0;
  var e = wa(), t = bn(), r = 0;
  function i(l) {
    return Object.keys(l).reduce(function(d, m) {
      var h = typeof l[m] == "string" ? { name: l[m] } : l[m], y = h.name, g = h.transform, v = g === void 0 ? function(P) {
        return P;
      } : g, C = v((0, e.readCookie)(y));
      return C && (d[m] = C), d;
    }, {});
  }
  Nr.getCookies = i;
  function s(l, d, m) {
    var h = l.host, y = h === void 0 ? "" : h, g = l.endpoint, v = g === void 0 ? "" : g;
    m === void 0 && (m = {}), y = typeof y == "function" ? y() : y, y = y || (0, t.getHost)(), v = m.endpoint || v, m.useBatch || (d._ = "" + (/* @__PURE__ */ new Date()).getTime() + r++);
    var C = m.useBatch ? [] : Object.keys(d).map(function(S) {
      return "".concat(encodeURIComponent(S), "=").concat(encodeURIComponent(d[S]));
    }, []), P = ["//".concat(y, "/").concat(v)].concat(C.length ? C.join("&") : []).join("?");
    return P.startsWith("//") && a() && (P = "https:" + P), P;
  }
  Nr.buildBiUrl = s;
  function a() {
    return typeof window < "u" && window?.location.protocol === "data:";
  }
  Nr.isDataProtocol = a;
  function c() {
    return "xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx".replace(/[xy]/g, function(l) {
      var d = Math.random() * 16 | 0, m = l === "x" ? d : d & 3 | 8;
      return m.toString(16);
    });
  }
  return Nr.guid = c, Nr;
}
var Hi = {}, Rm;
function HL() {
  if (Rm) return Hi;
  Rm = 1, Object.defineProperty(Hi, "__esModule", { value: !0 }), Hi.listen = void 0;
  var e = bn();
  function t(c, l, d) {
    if (!(!c || !c[l])) {
      var m = c[l];
      c[l] = function() {
        return d.apply(null, arguments), m.apply(c, arguments);
      };
    }
  }
  function r(c) {
    setTimeout(function() {
      return (0, e.getWindowIfTop)(function(l) {
        return c(l.location.href);
      });
    });
  }
  function i(c) {
    (0, e.getWindowIfTop)(function(l) {
      var d = l.history;
      return ["pushState", "replaceState"].forEach(function(m) {
        t(d, m, function(h, y, g) {
          return c(g);
        });
      });
    });
  }
  function s(c) {
    (0, e.getWindowIfTop)(function(l) {
      return l.addEventListener("popstate", function() {
        return c(l.location.href);
      });
    });
  }
  function a(c) {
    (0, e.getWindowIfTop)(function(l) {
      var d = l.document.referrer;
      [r, i, s].forEach(function(m) {
        return m(function(h) {
          c(d, h), d = h;
        });
      });
    });
  }
  return Hi.listen = a, Hi;
}
var Dm;
function VL() {
  if (Dm) return Bi;
  Dm = 1, Object.defineProperty(Bi, "__esModule", { value: !0 }), Bi.track = void 0;
  var e = Ea(), t = HL(), r = bn(), i = wa(), s = "__isTrackingPageViews__", a = "p", c = 19, l = 3;
  function d(v) {
    return v || !(0, r.isWebWorker)() && (0, r.isBackoffice)() && (0, r.getWindowIfTop)(function(C) {
      return !C[s];
    });
  }
  function m() {
    return (0, r.getWindowIfTop)(function(v) {
      return v[s] = !0;
    });
  }
  function h(v) {
    return v({ endpoint: a }).updateDefaults({ src: c, evid: l, vsi: (0, e.guid)() }).logger();
  }
  function y(v) {
    var C = h(v), P = 1;
    (0, t.listen)(function(S, w) {
      var f = (0, r.getWindowIfTop)(function(E) {
        return {
          sr: (0, i.getDesktopSize)(E),
          wr: (0, i.getWindowSize)(E)
        };
      }), _ = f.sr, b = f.wr;
      C.log({ from: S, to: w, fis: P, sr: _, wr: b }), P = 0;
    });
  }
  function g(v, C) {
    C === void 0 && (C = { force: !1 }), d(C.force) && (m(), y(v));
  }
  return Bi.track = g, Bi;
}
var kr = {}, xm = {
  policy: "getCurrentConsentPolicy",
  header: "_getConsentPolicyHeader",
  isMethod: !0
}, GL = {
  policy: "consentPolicy",
  header: "consentPolicyHeader",
  isMethod: !1
}, KL = {
  essential: !0,
  dataToThirdParty: !0,
  advertising: !0,
  functional: !0,
  analytics: !0
}, Jt;
function ZL() {
  return [QL, XL, JL, YL].forEach(function(e) {
    try {
      Jt || (Jt = e());
    } catch {
    }
  }), Jt;
}
function YL() {
  return window;
}
function JL() {
  return self;
}
function XL() {
  return global;
}
function QL() {
  return globalThis;
}
function Iu(e) {
  e === void 0 && (e = void 0), e && (Jt = e), !Jt && !e && (Jt = ZL());
  var t;
  try {
    typeof Jt.commonConfig == "object" && Jt.commonConfig.consentPolicy && (t = bu(Jt.commonConfig, GL)), !t && typeof Jt.consentPolicyManager == "object" && (t = bu(Jt.consentPolicyManager, xm)), !t && typeof Jt.Wix == "object" && typeof Jt.Wix.Utils == "object" && typeof Jt.Wix.Utils.getCurrentConsentPolicy == "function" && (t = bu(Jt.Wix.Utils, xm));
  } catch {
  }
  return t;
}
function bu(e, t) {
  return {
    getCurrentConsentPolicy: function() {
      var r = e[t.policy];
      return t.isMethod ? r() : r;
    },
    _getConsentPolicyHeader: function() {
      var r = e[t.header];
      return t.isMethod ? r() : r;
    },
    deleteReference: !t.isMethod
    // If it is an object pointer, there is no promise the same object will be updated.
  };
}
var eF = (
  /** @class */
  (function() {
    function e(t) {
      t && (this.env = t), this.consentPolicyAccess = Iu(this.env);
    }
    return e.prototype.clearReference = function() {
      this.consentPolicyAccess && this.consentPolicyAccess.deleteReference && (this.consentPolicyAccess = void 0);
    }, e.prototype.getCurrentConsentPolicy = function() {
      this.consentPolicyAccess || (this.consentPolicyAccess = Iu(this.env));
      var t = this.consentPolicyAccess && this.consentPolicyAccess.getCurrentConsentPolicy() || KL;
      return this.clearReference(), t.policy ? t.policy : t;
    }, e.prototype.getConsentPolicyHeader = function(t) {
      t === void 0 && (t = !1), this.consentPolicyAccess || (this.consentPolicyAccess = Iu(this.env));
      var r = this.consentPolicyAccess && this.consentPolicyAccess._getConsentPolicyHeader() || {
        "consent-policy": ""
      };
      return this.clearReference(), t ? r["consent-policy"] : r;
    }, e;
  })()
);
const tF = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  ConsentPolicyAccessor: eF
}, Symbol.toStringTag, { value: "Module" })), rF = /* @__PURE__ */ bl(tF);
var en = {}, tn = {}, Nm;
function kl() {
  if (Nm) return tn;
  Nm = 1;
  var e = tn && tn.__extends || /* @__PURE__ */ (function() {
    var i = function(s, a) {
      return i = Object.setPrototypeOf || { __proto__: [] } instanceof Array && function(c, l) {
        c.__proto__ = l;
      } || function(c, l) {
        for (var d in l) Object.prototype.hasOwnProperty.call(l, d) && (c[d] = l[d]);
      }, i(s, a);
    };
    return function(s, a) {
      if (typeof a != "function" && a !== null)
        throw new TypeError("Class extends value " + String(a) + " is not a constructor or null");
      i(s, a);
      function c() {
        this.constructor = s;
      }
      s.prototype = a === null ? Object.create(a) : (c.prototype = a.prototype, new c());
    };
  })();
  Object.defineProperty(tn, "__esModule", { value: !0 }), tn.APINotSupportedError = tn.AssertionError = void 0;
  var t = (
    /** @class */
    (function(i) {
      e(s, i);
      function s(a) {
        var c = i.call(this, a) || this;
        return c.name = c.constructor.name, c;
      }
      return s;
    })(Error)
  );
  tn.AssertionError = t;
  var r = (
    /** @class */
    (function(i) {
      e(s, i);
      function s(a) {
        var c = i.call(this, a) || this;
        return c.name = c.constructor.name, c;
      }
      return s;
    })(Error)
  );
  return tn.APINotSupportedError = r, tn;
}
var km;
function nF() {
  if (km) return en;
  km = 1, Object.defineProperty(en, "__esModule", { value: !0 }), en.ok = en.object = en.defined = void 0;
  var e = kl(), t = function(s, a) {
    if (s === void 0)
      throw new e.AssertionError(a);
  };
  en.defined = t;
  var r = function(s, a) {
    if (s !== void 0 && (typeof s != "object" || Array.isArray(s) || s === null))
      throw new e.AssertionError(a);
  };
  en.object = r;
  var i = function(s, a) {
    if (!s)
      throw new e.AssertionError(a);
  };
  return en.ok = i, en;
}
var zn = {}, Su = {}, $m;
function Hu() {
  return $m || ($m = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.Errors = e.EventCategories = e.PublishMethods = void 0, (function(t) {
      t.Auto = "auto", t.PostMessage = "postMessage", t.Fetch = "fetch";
    })(e.PublishMethods || (e.PublishMethods = {})), (function(t) {
      t.Essential = "essential", t.Functional = "functional", t.Analytics = "analytics";
    })(e.EventCategories || (e.EventCategories = {})), (function(t) {
      t[t.Unsupported = 0] = "Unsupported";
    })(e.Errors || (e.Errors = {}));
  })(Su)), Su;
}
var hr = {}, Mm;
function iF() {
  if (Mm) return hr;
  Mm = 1, Object.defineProperty(hr, "__esModule", { value: !0 }), hr.postMessageTransport = hr.xhrTransport = hr.fetchTransport = hr.pixelTransport = hr.beaconTransport = void 0;
  var e = wa(), t = kl();
  function r(l, d, m) {
    return m === void 0 && (m = !1), new Promise(function(h, y) {
      return (0, e.sendBeacon)(l, m ? JSON.stringify(d) : void 0) ? h() : y(new Error("Transport Error: Cannot send bi using beacon"));
    });
  }
  hr.beaconTransport = r;
  function i(l, d) {
    return new Promise(function(m, h) {
      var y = d || new window.Image(0, 0);
      y.onload = function() {
        return m();
      }, y.onerror = function() {
        return h(new Error("Transport Error: Cannot send bi using pixel"));
      }, y.src = l;
    });
  }
  hr.pixelTransport = i;
  function s(l, d, m, h) {
    if (m === void 0 && (m = "GET"), typeof h > "u") {
      if (typeof fetch > "u")
        return Promise.reject(new t.APINotSupportedError("fetch"));
      h = fetch;
    }
    var y = {
      method: m,
      credentials: "include"
    };
    return m === "POST" ? y.body = JSON.stringify(d) : y.keepalive = !0, h(l, y).then(function(g) {
      if (!g.ok)
        throw Error("Transport Error: Cannot send bi using fetch. Status: ".concat(g.status));
    });
  }
  hr.fetchTransport = s;
  function a(l, d, m) {
    return m === void 0 && (m = "GET"), new Promise(function(h, y) {
      var g = new XMLHttpRequest();
      g.open(m, "".concat(location.protocol).concat(l)), g.onload = h, g.onerror = function() {
        y(new Error("Transport Error: Cannot send bi using xhr."));
      }, g.withCredentials = !0, m === "POST" ? g.send(JSON.stringify(d)) : g.send();
    });
  }
  hr.xhrTransport = a;
  function c(l, d) {
    d === void 0 && (d = self.postMessage);
    var m = [l];
    return typeof WorkerGlobalScope > "u" && m.push("*"), d.apply(self, m);
  }
  return hr.postMessageTransport = c, hr;
}
var Lm;
function oF() {
  return Lm || (Lm = 1, (function(e) {
    var t = zn && zn.__assign || function() {
      return t = Object.assign || function(w) {
        for (var f, _ = 1, b = arguments.length; _ < b; _++) {
          f = arguments[_];
          for (var E in f) Object.prototype.hasOwnProperty.call(f, E) && (w[E] = f[E]);
        }
        return w;
      }, t.apply(this, arguments);
    }, r = zn && zn.__rest || function(w, f) {
      var _ = {};
      for (var b in w) Object.prototype.hasOwnProperty.call(w, b) && f.indexOf(b) < 0 && (_[b] = w[b]);
      if (w != null && typeof Object.getOwnPropertySymbols == "function")
        for (var E = 0, b = Object.getOwnPropertySymbols(w); E < b.length; E++)
          f.indexOf(b[E]) < 0 && Object.prototype.propertyIsEnumerable.call(w, b[E]) && (_[b[E]] = w[b[E]]);
      return _;
    };
    Object.defineProperty(e, "__esModule", { value: !0 }), e.getTransformers = e.getPublisher = e.postMessagePublisher = e.xhrPublisher = e.fetchPublisher = e.beaconPublisher = e.imagePublisher = e.resolvePublisher = void 0;
    var i = Ea(), s = bn(), a = kl(), c = Hu(), l = iF(), d = function(w) {
      return w.useBatch ? "POST" : "GET";
    }, m = function(w, f) {
      var _, b;
      return w.publishMethod === c.PublishMethods.PostMessage ? (_ = C, b = f && f[c.PublishMethods.PostMessage]) : w.publishMethod === c.PublishMethods.Fetch ? (_ = g, b = f && f[c.PublishMethods.Fetch]) : (0, s.isWebWorker)() ? _ = g : _ = y, _(w, b);
    };
    e.resolvePublisher = m;
    function h(w) {
      return w === void 0 && (w = {}), function(_, b) {
        if (b === void 0 && (b = {}), b.useBatch)
          throw new a.APINotSupportedError("Can't use image publisher to send batched events.");
        var E = (0, i.buildBiUrl)(w, _, b);
        return (0, l.pixelTransport)(E, b.image);
      };
    }
    e.imagePublisher = h;
    function y(w) {
      return w === void 0 && (w = {}), function(_, b) {
        b === void 0 && (b = {});
        var E = (0, i.buildBiUrl)(w, _, b);
        return (0, l.beaconTransport)(E, _, !!b.useBatch).catch(function() {
          var A = d(b);
          return b.useBatch ? (0, l.fetchTransport)(E, _, A).catch(function(R) {
            return R instanceof a.APINotSupportedError ? (0, l.xhrTransport)(E, _, A) : Promise.reject(R);
          }) : (0, l.pixelTransport)(E, b.image);
        });
      };
    }
    e.beaconPublisher = y;
    function g(w, f) {
      return w === void 0 && (w = {}), function(b, E) {
        E === void 0 && (E = {});
        var A = (0, i.buildBiUrl)(w, b, E), R = d(E);
        return (0, l.fetchTransport)(A, b, R, f).catch(function(U) {
          return U instanceof a.APINotSupportedError ? (0, l.xhrTransport)(A, b, R) : Promise.reject(U);
        });
      };
    }
    e.fetchPublisher = g;
    function v(w) {
      return w === void 0 && (w = {}), function(_, b) {
        b === void 0 && (b = {});
        var E = (0, i.buildBiUrl)(w, _, b), A = d(b);
        return (0, l.xhrTransport)(E, _, A);
      };
    }
    e.xhrPublisher = v;
    function C(w, f) {
      return function(b) {
        return (0, l.postMessageTransport)(b, f);
      };
    }
    e.postMessagePublisher = C;
    function P(w, f) {
      return (0, e.resolvePublisher)(w, f);
    }
    e.getPublisher = P;
    var S = function(w, f) {
      var _, b;
      f && (typeof f != "function" && f.postMessage && w.publishMethod === c.PublishMethods.PostMessage ? b = f.postMessage : typeof f == "function" && (_ = f));
      var E = _, A = function(R, U) {
        if (U.useBatch) {
          var Y = function(Q) {
            return Q?.endpoint || U.endpoint || w.endpoint;
          };
          R.e = R.e.map(function(Q) {
            var K = Q.context, re = r(Q, ["context"]), ie = t(t({}, re), { f: t(t({}, re.f), { _rp: Y(K) }) });
            return ie;
          });
        }
        return b ? b(R) : R;
      };
      return { eventTransformer: E, payloadTransformer: A };
    };
    e.getTransformers = S;
  })(zn)), zn;
}
var Cu = {}, Fm;
function ry() {
  return Fm || (Fm = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.getWixHost = e.getBranchId = e.getBrand = e.getCommonConfigValue = void 0;
    var t = bn(), r = Nl(), i = function() {
      return (0, t.getGlobal)(function(d) {
        return d.Wix && d.Wix.Utils && d.Wix.Utils.commonConfig || d.commonConfig;
      });
    }, s = function(d, m, h) {
      return m === void 0 && (m = i()), h === void 0 && (h = r.DefaultCommonConfig[d]), m = m && typeof m.getAll == "function" ? m.getAll() : m, !m || typeof m[d] > "u" ? h : m[d];
    };
    e.getCommonConfigValue = s;
    var a = function(d) {
      return (0, e.getCommonConfigValue)("brand", d(), (0, t.getBrandByDomain)() || r.DefaultBrand);
    };
    e.getBrand = a;
    var c = function(d) {
      return (0, e.getCommonConfigValue)("branchId", d());
    };
    e.getBranchId = c;
    var l = function(d) {
      return (0, e.getCommonConfigValue)("host", d());
    };
    e.getWixHost = l;
  })(Cu)), Cu;
}
var Pu = {}, Um;
function sF() {
  return Um || (Um = 1, (function(e) {
    Object.defineProperty(e, "__esModule", { value: !0 }), e.getCommonDefaults = e.getUserDefaults = e.transformDefaults = void 0;
    var t = Nl(), r = wa(), i = ry(), s = bn(), a = Ea(), c = function(y) {
      return Object.keys(y).reduce(function(g, v) {
        var C = t.EventContextMap[v] || v;
        return g[C] = y[v], g;
      }, {});
    };
    e.transformDefaults = c;
    var l = function() {
      return (0, a.getCookies)({
        clientId: "_wixCIDX",
        uuid: {
          name: "_wixUIDX",
          transform: function(y) {
            return typeof y == "string" && y.split("|")[1];
          }
        }
      });
    };
    e.getUserDefaults = l;
    var d = function(y, g) {
      return (0, e.transformDefaults)({
        brandId: function() {
          return (0, i.getBrand)(y);
        },
        siteBranchId: function() {
          return (0, i.getBranchId)(y);
        },
        screenResolution: function() {
          return h();
        },
        ms: function() {
          return Math.round((0, r.now)());
        },
        isHeadless: function() {
          return m(y);
        },
        hostingPlatform: function() {
          return (0, i.getWixHost)(y);
        },
        lv: t.LoggerVersion
      });
    };
    e.getCommonDefaults = d;
    var m = function(y) {
      return (0, i.getWixHost)(y) === t.HeadlessHost || void 0;
    }, h = function() {
      return (0, s.getWindowIfTop)(function(y) {
        return (0, r.getDesktopSize)(y);
      }) || t.DefaultScreenResolution;
    };
  })(Pu)), Pu;
}
var qm;
function aF() {
  return qm || (qm = 1, (function(e) {
    var t = kr && kr.__assign || function() {
      return t = Object.assign || function(w) {
        for (var f, _ = 1, b = arguments.length; _ < b; _++) {
          f = arguments[_];
          for (var E in f) Object.prototype.hasOwnProperty.call(f, E) && (w[E] = f[E]);
        }
        return w;
      }, t.apply(this, arguments);
    }, r = kr && kr.__createBinding || (Object.create ? (function(w, f, _, b) {
      b === void 0 && (b = _);
      var E = Object.getOwnPropertyDescriptor(f, _);
      (!E || ("get" in E ? !f.__esModule : E.writable || E.configurable)) && (E = { enumerable: !0, get: function() {
        return f[_];
      } }), Object.defineProperty(w, b, E);
    }) : (function(w, f, _, b) {
      b === void 0 && (b = _), w[b] = f[_];
    })), i = kr && kr.__setModuleDefault || (Object.create ? (function(w, f) {
      Object.defineProperty(w, "default", { enumerable: !0, value: f });
    }) : function(w, f) {
      w.default = f;
    }), s = kr && kr.__importStar || function(w) {
      if (w && w.__esModule) return w;
      var f = {};
      if (w != null) for (var _ in w) _ !== "default" && Object.prototype.hasOwnProperty.call(w, _) && r(f, w, _);
      return i(f, w), f;
    };
    Object.defineProperty(e, "__esModule", { value: !0 }), e.BiLoggerClientFactory = e.createBatchQueue = e.manager = e.factory = e.Factory = e.setHost = e.EventCategories = e.PublishMethods = void 0;
    var a = ty(), c = rF, l = s(nF()), d = oF(), m = ry(), h = bn(), y = Hu(), g = sF(), v = Hu();
    Object.defineProperty(e, "PublishMethods", { enumerable: !0, get: function() {
      return v.PublishMethods;
    } }), Object.defineProperty(e, "EventCategories", { enumerable: !0, get: function() {
      return v.EventCategories;
    } });
    var C = bn();
    Object.defineProperty(e, "setHost", { enumerable: !0, get: function() {
      return C.setHost;
    } });
    var P = (
      /** @class */
      (function() {
        function w(f) {
          f === void 0 && (f = {}), this.options = f, this.commonConfigGetter = function() {
          }, this.initialized = !1, l.ok(!f.publishMethod || Object.keys(y.PublishMethods).map(function(_) {
            return y.PublishMethods[_];
          }).indexOf(f.publishMethod) !== -1, 'Unsupported publish method "'.concat(f.publishMethod, '"')), w.consentPolicyAccessor = w.consentPolicyAccessor || new c.ConsentPolicyAccessor(), this.loggerClientFactory = (0, a.factory)();
        }
        return w.prototype.initFactory = function() {
          var f = this;
          if (this.initialized)
            return this.loggerClientFactory;
          this.initialized = !0, this.updateDefaults((0, g.getCommonDefaults)(this.commonConfigGetter, w.consentPolicyAccessor)), this.withUserContext((0, g.getUserDefaults)());
          var _ = t(t({}, this.options), { host: this.options.host || (function() {
            return (0, h.getHost)((0, m.getBrand)(f.commonConfigGetter));
          }) }), b = (0, d.getPublisher)(_, this.publishFunctions), E = (0, d.getTransformers)(_, this.transformer), A = E.eventTransformer, R = E.payloadTransformer, U = this.loggerClientFactory.addPublisher(b).withConsentPolicyGetter(function() {
            return w.consentPolicyAccessor.getCurrentConsentPolicy();
          });
          return A && U.withEventTransformer(A), R && U.withPayloadTransformer(R), U;
        }, w.prototype.withTransformer = function(f) {
          return l.defined(f, "Transformer must be provided"), l.ok(typeof f == "function" || f && typeof f[y.PublishMethods.PostMessage] == "function", "Valid transformer must be provided"), this.transformer = f, this;
        }, w.prototype.withPublishFunction = function(f) {
          return l.defined(f, "Publish functions object must be provided"), l.ok(this.options.publishMethod && this.options.publishMethod !== y.PublishMethods.Auto, "Publish function can be used only when using a custom publish method"), l.ok(f && typeof f[this.options.publishMethod] == "function", "Valid publish function must be provided"), this.publishFunctions = f, this;
        }, w.prototype.withUserContext = function(f) {
          return l.defined(f, "User context object must be provided"), this.updateDefaults((0, g.transformDefaults)(f)), this;
        }, w.prototype.withUoUContext = function(f) {
          return l.defined(f, "UoU context object must be provided"), this.updateDefaults((0, g.transformDefaults)(f)), this;
        }, w.prototype.withNonEssentialContext = function(f) {
          return l.defined(f, "Non-essential context object must be provided"), this.loggerClientFactory.updateNonEssentialDefaults((0, g.transformDefaults)(f)), this;
        }, w.prototype.withCommonConfigGetter = function(f) {
          return l.defined(f, "Common config getter must be provided"), l.ok(typeof f == "function", "Common config getter must be a function"), this.commonConfigGetter = f, this;
        }, w.prototype.updateDefaults = function(f) {
          return this.loggerClientFactory.updateDefaults(f), this;
        }, w.prototype.setMuted = function(f) {
          return this.loggerClientFactory.setMuted(f), this;
        }, w.prototype.setEvents = function(f) {
          return this.loggerClientFactory.setEvents(f), this;
        }, w.prototype.setGlobalBatchQueue = function(f) {
          return this.loggerClientFactory.setGlobalBatchQueue(f), this;
        }, w.prototype.onError = function(f) {
          return this.loggerClientFactory.setPublisherFailHandler(f), this;
        }, w.prototype.logger = function(f) {
          f === void 0 && (f = {});
          var _ = this.options, b = _.endpoint, E = _.useBatch, A = this.initFactory().logger(t({ endpoint: b, useBatch: E }, f));
          return A;
        }, w;
      })()
    );
    e.Factory = P;
    var S = function(w) {
      return w === void 0 && (w = {}), new P(w);
    };
    e.factory = S, e.manager = a.manager, e.createBatchQueue = a.createBatchQueue, e.BiLoggerClientFactory = a.BiLoggerFactory;
  })(kr)), kr;
}
var zm;
function cF() {
  return zm || (zm = 1, (function(e) {
    var t = Qr && Qr.__createBinding || (Object.create ? (function(d, m, h, y) {
      y === void 0 && (y = h);
      var g = Object.getOwnPropertyDescriptor(m, h);
      (!g || ("get" in g ? !m.__esModule : g.writable || g.configurable)) && (g = { enumerable: !0, get: function() {
        return m[h];
      } }), Object.defineProperty(d, y, g);
    }) : (function(d, m, h, y) {
      y === void 0 && (y = h), d[y] = m[h];
    })), r = Qr && Qr.__setModuleDefault || (Object.create ? (function(d, m) {
      Object.defineProperty(d, "default", { enumerable: !0, value: m });
    }) : function(d, m) {
      d.default = m;
    }), i = Qr && Qr.__importStar || function(d) {
      if (d && d.__esModule) return d;
      var m = {};
      if (d != null) for (var h in d) h !== "default" && Object.prototype.hasOwnProperty.call(d, h) && t(m, d, h);
      return r(m, d), m;
    };
    Object.defineProperty(e, "__esModule", { value: !0 }), e.BiLoggerClientFactory = e.EventCategories = e.createBatchQueue = e.manager = e.setHost = e.factory = void 0;
    var s = ty(), a = i(VL()), c = i(aF()), l = function(d) {
      d === void 0 && (d = {});
      var m = d.trackSession || typeof d.trackSession > "u";
      return m && a.track(c.factory, { force: m === "force" }), c.factory(d);
    };
    e.factory = l, e.setHost = c.setHost, e.manager = s.manager, e.createBatchQueue = s.createBatchQueue, e.EventCategories = c.EventCategories, e.BiLoggerClientFactory = c.BiLoggerClientFactory, e.default = {
      factory: e.factory,
      setHost: c.setHost,
      manager: s.manager,
      createBatchQueue: s.createBatchQueue,
      EventCategories: c.EventCategories,
      BiLoggerClientFactory: c.BiLoggerClientFactory
    };
  })(Qr)), Qr;
}
var uF = cF();
const lF = /* @__PURE__ */ Il(uF);
var dF = function(e, t) {
  var r = {};
  for (var i in e) Object.prototype.hasOwnProperty.call(e, i) && t.indexOf(i) < 0 && (r[i] = e[i]);
  if (e != null && typeof Object.getOwnPropertySymbols == "function")
    for (var s = 0, i = Object.getOwnPropertySymbols(e); s < i.length; s++)
      t.indexOf(i[s]) < 0 && Object.prototype.propertyIsEnumerable.call(e, i[s]) && (r[i[s]] = e[i[s]]);
  return r;
};
const fF = { endpoint: "" }, hF = (e) => (t = {}) => {
  const { defaults: r } = t, i = dF(t, ["defaults"]), s = Object.assign(Object.assign({}, fF), i), a = typeof e.factory == "function" ? e.factory(s) : e, c = pF(a);
  return r ? c.util.updateDefaults(r) : c;
}, pF = (e) => new mF(e);
class mF {
  constructor(t) {
    this.biLoggerClientFactoryInstance = t, this.util = {
      updateDefaults: (r) => (this.biLoggerClientFactoryInstance.updateDefaults(r), this),
      log: (r, i) => this.bi.log(r, i)
    }, t.updateDefaults({ src: 112 }), this.bi = t.logger({});
  }
  wixDocsSendRequestClient(t) {
    return this.bi.log(Object.assign({ evid: 11, src: 112 }, t), { endpoint: "" });
  }
  wixDocsPlaygroundLinksDropdownClick(t) {
    return this.bi.log(Object.assign({ evid: 12, src: 112 }, t), { endpoint: "" });
  }
  wixDocsViewLiveSiteClick(t) {
    return this.bi.log(Object.assign({ evid: 1300, src: 112 }, t), { endpoint: "" });
  }
  wixDocsStartLoadingPage(t) {
    return this.bi.log(Object.assign({ evid: 1400, src: 112 }, t), { endpoint: "" });
  }
  wixDocsFinishLoadingPage(t) {
    return this.bi.log(Object.assign({ evid: 1401, src: 112 }, t), { endpoint: "" });
  }
  wixDocsSearchOpened(t) {
    return this.bi.log(Object.assign({ evid: 1403, src: 112 }, t), { endpoint: "" });
  }
  wixDocsTypeASearchTerm(t) {
    return this.bi.log(Object.assign({ evid: 1404, src: 112 }, t), { endpoint: "" });
  }
  wixDocsScrollingInSearchResultView(t) {
    return this.bi.log(Object.assign({ evid: 1405, src: 112 }, t), { endpoint: "" });
  }
  wixDocsHoverOverASearchResultItem(t) {
    return this.bi.log(Object.assign({ evid: 1406, src: 112 }, t), { endpoint: "" });
  }
  wixDocsChooseASearchResult(t) {
    return this.bi.log(Object.assign({ evid: 1407, src: 112 }, t), { endpoint: "" });
  }
  wixDocsCloseSearchDialog(t) {
    return this.bi.log(Object.assign({ evid: 1408, src: 112 }, t), { endpoint: "" });
  }
  wixDocsSidebarState(t) {
    return this.bi.log(Object.assign({ evid: 1409, src: 112 }, t), { endpoint: "" });
  }
  wixDocsClickOnSidebarItem(t) {
    return this.bi.log(Object.assign({ evid: 1410, src: 112 }, t), { endpoint: "" });
  }
  wixDocsNavbarLoaded(t) {
    return this.bi.log(Object.assign({ evid: 1411, src: 112 }, t), { endpoint: "" });
  }
  wixDocsClickedOnNavbar(t) {
    return this.bi.log(Object.assign({ evid: 1412, src: 112 }, t), { endpoint: "" });
  }
  wixDocsClickOnGiveFeedback(t) {
    return this.bi.log(Object.assign({ evid: 1413, src: 112 }, t), { endpoint: "" });
  }
  wixDocsSubmitFeedback(t) {
    return this.bi.log(Object.assign({ evid: 1414, src: 112 }, t), { endpoint: "" });
  }
  wixDocsClickInPage(t) {
    return this.bi.log(Object.assign({ evid: 1415, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorSideBarActionClick(t) {
    return this.bi.log(Object.assign({ evid: 1416, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorSideBarActionFinished(t) {
    return this.bi.log(Object.assign({ evid: 1417, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorSideBarPositionChanged(t) {
    return this.bi.log(Object.assign({ evid: 1418, src: 112 }, t), { endpoint: "" });
  }
  wixDocsDocsWasPublished(t) {
    return this.bi.log(Object.assign({ evid: 1419, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMainPageClick(t) {
    return this.bi.log(Object.assign({ evid: 1420, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMainPageScroll(t) {
    return this.bi.log(Object.assign({ evid: 1421, src: 112 }, t), { endpoint: "" });
  }
  wixDocsModalWasOpen(t) {
    return this.bi.log(Object.assign({ evid: 1422, src: 112 }, t), { endpoint: "" });
  }
  wixDocsModalWasClose(t) {
    return this.bi.log(Object.assign({ evid: 1423, src: 112 }, t), { endpoint: "" });
  }
  wixDocsModalClick(t) {
    return this.bi.log(Object.assign({ evid: 1424, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorEditModeStatusChange(t) {
    return this.bi.log(Object.assign({ evid: 1425, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorSideBarActionMoveToReview(t) {
    return this.bi.log(Object.assign({ evid: 1426, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorVersionsSideBarLoaded(t) {
    return this.bi.log(Object.assign({ evid: 1427, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorVersionsSideBarClicks(t) {
    return this.bi.log(Object.assign({ evid: 1428, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorContentFilterChange(t) {
    return this.bi.log(Object.assign({ evid: 1429, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorInstructionsClicks(t) {
    return this.bi.log(Object.assign({ evid: 1430, src: 112 }, t), { endpoint: "" });
  }
  wixDocsMenuEditorReviewSaveModalClicks(t) {
    return this.bi.log(Object.assign({ evid: 1431, src: 112 }, t), { endpoint: "" });
  }
  relativeLinksFailure(t) {
    return this.bi.log(Object.assign({ evid: 1432, src: 112 }, t), { endpoint: "" });
  }
  wixDocsClickOnLinks(t) {
    return this.bi.log(Object.assign({ evid: 1433, src: 112 }, t), { endpoint: "" });
  }
  apiExampleGenerationCompletedByAiTool(t) {
    return this.bi.log(Object.assign({ evid: 1434, src: 112 }, t), { endpoint: "" });
  }
  wixDocsVisitLocalViewer(t) {
    return this.bi.log(Object.assign({ evid: 15, src: 112 }, t), { endpoint: "" });
  }
  wixDocsOpenCloseExamples(t) {
    return this.bi.log(Object.assign({ evid: 16, src: 112 }, t), { endpoint: "" });
  }
  docsRedirectFailure(t) {
    return this.bi.log(Object.assign({ evid: 1600, src: 112 }, t), { endpoint: "" });
  }
  wixDocsRelatedSiteClick(t) {
    return this.bi.log(Object.assign({ evid: 17, src: 112 }, t), { endpoint: "" });
  }
  wixDocsViewSourceClick(t) {
    return this.bi.log(Object.assign({ evid: 18, src: 112 }, t), { endpoint: "" });
  }
  wixDocsObjectShowMembersClick(t) {
    return this.bi.log(Object.assign({ evid: 19, src: 112 }, t), { endpoint: "" });
  }
  wixDocsSiteVisit(t) {
    return this.bi.log(Object.assign({ evid: 2, src: 112 }, t), { endpoint: "" });
  }
  wixDocsGiveFeedbackClick(t) {
    return this.bi.log(Object.assign({ evid: 3, src: 112 }, t), { endpoint: "" });
  }
  wixDocsSearchResults(t) {
    return this.bi.log(Object.assign({ evid: 4, src: 112 }, t), { endpoint: "" });
  }
  wixDocsNavigationClick(t) {
    return this.bi.log(Object.assign({ evid: 5, src: 112 }, t), { endpoint: "" });
  }
  wixDocsContactOwnerLinkClicked(t) {
    return this.bi.log(Object.assign({ evid: 6, src: 112 }, t), { endpoint: "" });
  }
  wixDocsCopyCode(t) {
    return this.bi.log(Object.assign({ evid: 7, src: 112 }, t), { endpoint: "" });
  }
  wixDocsTryItOutClick(t) {
    return this.bi.log(Object.assign({ evid: 8, src: 112 }, t), { endpoint: "" });
  }
  wixDocsShareableLinkClick(t) {
    return this.bi.log(Object.assign({ evid: 9, src: 112 }, t), { endpoint: "" });
  }
  publicSdkCall(t) {
    return this.bi.log(Object.assign({ evid: 1606, src: 11 }, t), { endpoint: "" });
  }
  oauthAppClickOnOauthAppAction(t) {
    return this.bi.log(Object.assign({ evid: 100, src: 154 }, t), { endpoint: "" });
  }
  oauthAppClickAtTheOauthAppMainPage(t) {
    return this.bi.log(Object.assign({ evid: 101, src: 154 }, t), { endpoint: "" });
  }
  oauthAppClickNextCloseAtTheCreateOauthAppDialog(t) {
    return this.bi.log(Object.assign({ evid: 102, src: 154 }, t), { endpoint: "" });
  }
  oauthAppClickAtTheCreateEditOauthAppPage(t) {
    return this.bi.log(Object.assign({ evid: 103, src: 154 }, t), { endpoint: "" });
  }
  oauthAppClickOnCloseFromCreateEditOauthAppPage(t) {
    return this.bi.log(Object.assign({ evid: 104, src: 154 }, t), { endpoint: "" });
  }
  oauthAppClickOnSaveFromCreateEditOauthAppPage(t) {
    return this.bi.log(Object.assign({ evid: 105, src: 154 }, t), { endpoint: "" });
  }
  oauthAppClickAtTheDeleteOauthAppDialog(t) {
    return this.bi.log(Object.assign({ evid: 106, src: 154 }, t), { endpoint: "" });
  }
  oauthAppOauthAppActionWasMade(t) {
    return this.bi.log(Object.assign({ evid: 107, src: 154 }, t), { endpoint: "" });
  }
  oauthAppClickAtTheGenerateClientSecretDialog(t) {
    return this.bi.log(Object.assign({ evid: 108, src: 154 }, t), { endpoint: "" });
  }
  oauthAppOauthAppActionWasMadeServer(t) {
    return this.bi.log(Object.assign({ evid: 151, src: 154 }, t), { endpoint: "" });
  }
  apiKeysStartGenerateKey(t) {
    return this.bi.log(Object.assign({ evid: 202, src: 154 }, t), { endpoint: "" });
  }
  apiKeysFinishGenerateKey(t) {
    return this.bi.log(Object.assign({ evid: 203, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnActionFromThe3Dots(t) {
    return this.bi.log(Object.assign({ evid: 204, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnGenerateKeyTopButton(t) {
    return this.bi.log(Object.assign({ evid: 205, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnGenerateKeyEmptyState(t) {
    return this.bi.log(Object.assign({ evid: 206, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnViewApiReferences(t) {
    return this.bi.log(Object.assign({ evid: 207, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnCopyAccountId(t) {
    return this.bi.log(Object.assign({ evid: 208, src: 154 }, t), { endpoint: "" });
  }
  apiKeysStartEditKey(t) {
    return this.bi.log(Object.assign({ evid: 209, src: 154 }, t), { endpoint: "" });
  }
  apiKeysFinishEditKey(t) {
    return this.bi.log(Object.assign({ evid: 210, src: 154 }, t), { endpoint: "" });
  }
  apiKeysStartDuplicateKey(t) {
    return this.bi.log(Object.assign({ evid: 211, src: 154 }, t), { endpoint: "" });
  }
  apiKeysFinishDuplicateKey(t) {
    return this.bi.log(Object.assign({ evid: 212, src: 154 }, t), { endpoint: "" });
  }
  apiKeysStartRotateKey(t) {
    return this.bi.log(Object.assign({ evid: 213, src: 154 }, t), { endpoint: "" });
  }
  apiKeysFinishRotateKey(t) {
    return this.bi.log(Object.assign({ evid: 214, src: 154 }, t), { endpoint: "" });
  }
  apiKeysStartDeleteKey(t) {
    return this.bi.log(Object.assign({ evid: 215, src: 154 }, t), { endpoint: "" });
  }
  apiKeysFinishDeleteKey(t) {
    return this.bi.log(Object.assign({ evid: 216, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnSendCode(t) {
    return this.bi.log(Object.assign({ evid: 217, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnSendCodeAgain(t) {
    return this.bi.log(Object.assign({ evid: 218, src: 154 }, t), { endpoint: "" });
  }
  apiKeysClickOnOauthPageLink(t) {
    return this.bi.log(Object.assign({ evid: 227, src: 154 }, t), { endpoint: "" });
  }
  triggerValueWasSelected(t) {
    return this.bi.log(Object.assign({ evid: 400, src: 154 }, t), { endpoint: "" });
  }
  zapierTestDataClick(t) {
    return this.bi.log(Object.assign({ evid: 401, src: 154 }, t), { endpoint: "" });
  }
  zapierCustomZapCreatedOrDeleted(t) {
    return this.bi.log(Object.assign({ evid: 402, src: 154 }, t), { endpoint: "" });
  }
  graphqlCall(t) {
    return this.bi.log(Object.assign({ evid: 400, src: 155 }, t), { endpoint: "" });
  }
  autoVeloSiteCallForAMethod(t) {
    return this.bi.log(Object.assign({ evid: 401, src: 155 }, t), { endpoint: "" });
  }
  appsSettingsDeletionCandidate(t) {
    return this.bi.log(Object.assign({ evid: 700, src: 155 }, t), { endpoint: "" });
  }
  settingsAccess(t) {
    return this.bi.log(Object.assign({ evid: 800, src: 155 }, t), { endpoint: "" });
  }
  apiBlockGaRule(t) {
    return this.bi.log(Object.assign({ evid: 801, src: 155 }, t), { endpoint: "" });
  }
  headlessAddWixToYourProjectDialogIsShown(t) {
    return this.bi.log(Object.assign({ evid: 13, src: 160 }, t), { endpoint: "" });
  }
  headlessOAuthInstalled(t) {
    return this.bi.log(Object.assign({ evid: 15, src: 160 }, t), { endpoint: "" });
  }
  headlessAddWixToYourProjectDialogClick(t) {
    return this.bi.log(Object.assign({ evid: 16, src: 160 }, t), { endpoint: "" });
  }
  headlessDeployThisTemplatePageIsShown(t) {
    return this.bi.log(Object.assign({ evid: 17, src: 160 }, t), { endpoint: "" });
  }
  headlessDeployThisTemplatePageClick(t) {
    return this.bi.log(Object.assign({ evid: 18, src: 160 }, t), { endpoint: "" });
  }
  headlessResumeSetUpDialogIsShown(t) {
    return this.bi.log(Object.assign({ evid: 19, src: 160 }, t), { endpoint: "" });
  }
  copyOfHeadlessResumeSetUpDialogClick(t) {
    return this.bi.log(Object.assign({ evid: 20, src: 160 }, t), { endpoint: "" });
  }
  webhooksInDcCodeExampleWindowClicks(t) {
    return this.bi.log(Object.assign({ evid: 11905, src: 96 }, t), { endpoint: "" });
  }
  webhooksInDcTriggeredTestModalClicks(t) {
    return this.bi.log(Object.assign({ evid: 11906, src: 96 }, t), { endpoint: "" });
  }
  webhooksInDcCodeExampleWindowScroll(t) {
    return this.bi.log(Object.assign({ evid: 11907, src: 96 }, t), { endpoint: "" });
  }
  webhooksInDcCreateEventPageClicks(t) {
    return this.bi.log(Object.assign({ evid: 11908, src: 96 }, t), { endpoint: "" });
  }
  webhooksInDcMainPageClicks(t) {
    return this.bi.log(Object.assign({ evid: 12301, src: 96 }, t), { endpoint: "" });
  }
  wixDocs404PageLoaded(t) {
    return this.bi.log(Object.assign({ evid: 10, src: 112 }, t), { endpoint: "" });
  }
  wixDocsSendRequestServer(t) {
    return this.bi.log(Object.assign({ evid: 111, src: 112 }, t), { endpoint: "" });
  }
  wixDocsFeedbackSubmittedServer(t) {
    return this.bi.log(Object.assign({ evid: 112, src: 112 }, t), { endpoint: "" });
  }
  testTokenTokenGeneratedServerless(t) {
    return this.bi.log(Object.assign({ evid: 1200, src: 112 }, t), { endpoint: "" });
  }
  docsAiAssistantClickSrc112Evid13(t) {
    return this.bi.log(Object.assign({ evid: 13, src: 112 }, t), { endpoint: "" });
  }
  wixDocsChangelogFilterUsage(t) {
    return this.bi.log(Object.assign({ evid: 1301, src: 112 }, t), { endpoint: "" });
  }
  wixDocsClickOnItem(t) {
    return this.bi.log(Object.assign({ evid: 1302, src: 112 }, t), { endpoint: "" });
  }
  wixDocsChangelogItemSeen(t) {
    return this.bi.log(Object.assign({ evid: 1303, src: 112 }, t), { endpoint: "" });
  }
  wixDocsChangelogRssModalActions(t) {
    return this.bi.log(Object.assign({ evid: 1304, src: 112 }, t), { endpoint: "" });
  }
  docsAiAssistantAnswerSrc112Evid14(t) {
    return this.bi.log(Object.assign({ evid: 14, src: 112 }, t), { endpoint: "" });
  }
  docsSsrRequest(t) {
    return this.bi.log(Object.assign({ evid: 140, src: 112 }, t), { endpoint: "" });
  }
  docsAiAssistantOpenCloseSrc112Evid1435(t) {
    return this.bi.log(Object.assign({ evid: 1435, src: 112 }, t), { endpoint: "" });
  }
  docsAiAssistantCostSrc112Evid1436(t) {
    return this.bi.log(Object.assign({ evid: 1436, src: 112 }, t), { endpoint: "" });
  }
  wixDocsHoverOnContentTerms(t) {
    return this.bi.log(Object.assign({ evid: 1437, src: 112 }, t), { endpoint: "" });
  }
  wixDocsHover(t) {
    return this.bi.log(Object.assign({ evid: 1438, src: 112 }, t), { endpoint: "" });
  }
  wixDocsRedirectByExternalIdSrc112Evid1601(t) {
    return this.bi.log(Object.assign({ evid: 1601, src: 112 }, t), { endpoint: "" });
  }
  wixDocsToggleClick(t) {
    return this.bi.log(Object.assign({ evid: 22, src: 112 }, t), { endpoint: "" });
  }
  gitToResourceUpdateSrc112Evid30(t) {
    return this.bi.log(Object.assign({ evid: 30, src: 112 }, t), { endpoint: "" });
  }
  prodTablesToolActionStatusSrc11Evid1999(t) {
    return this.bi.log(Object.assign({ evid: 1999, src: 11 }, t), { endpoint: "" });
  }
  prodTablesToolCtaClickSrc11Evid2000(t) {
    return this.bi.log(Object.assign({ evid: 2e3, src: 11 }, t), { endpoint: "" });
  }
  papiCleanExampleRunSrc11Evid290(t) {
    return this.bi.log(Object.assign({ evid: 290, src: 11 }, t), { endpoint: "" });
  }
  codegenAgentSessionStartSrc11Evid299(t) {
    return this.bi.log(Object.assign({ evid: 299, src: 11 }, t), { endpoint: "" });
  }
  codegenAgentSessionEndSrc11Evid304(t) {
    return this.bi.log(Object.assign({ evid: 304, src: 11 }, t), { endpoint: "" });
  }
  codegenAgentSessionErrorSrc11Evid305(t) {
    return this.bi.log(Object.assign({ evid: 305, src: 11 }, t), { endpoint: "" });
  }
  astraCmdEnteredSrc11Evid4001(t) {
    return this.bi.log(Object.assign({ evid: 4001, src: 11 }, t), { endpoint: "" });
  }
  headlessQuickStartModalShown(t) {
    return this.bi.log(Object.assign({ evid: 11, src: 151 }, t), { endpoint: "" });
  }
  headlessPlaygroundModalFinishedLoading(t) {
    return this.bi.log(Object.assign({ evid: 12, src: 151 }, t), { endpoint: "" });
  }
  headlessMigrationTourModalShown(t) {
    return this.bi.log(Object.assign({ evid: 8, src: 154 }, t), { endpoint: "" });
  }
  n8NTriggerActionSrc154Evid810(t) {
    return this.bi.log(Object.assign({ evid: 810, src: 154 }, t), { endpoint: "" });
  }
  webhooksDispatcherResponseChannelTopicSrc155Evid3(t) {
    return this.bi.log(Object.assign({ evid: 3, src: 155 }, t), { endpoint: "" });
  }
  testSrc184Evid9999(t) {
    return this.bi.log(Object.assign({ evid: 9999, src: 184 }, t), { endpoint: "" });
  }
  wixMcpRequestSrc39Evid1607(t) {
    return this.bi.log(Object.assign({ evid: 1607, src: 39 }, t), { endpoint: "" });
  }
  webMcpLoadedSrc39Evid1611(t) {
    return this.bi.log(Object.assign({ evid: 1611, src: 39 }, t), { endpoint: "" });
  }
  executeWixApiToolRequestSrc39Evid1612(t) {
    return this.bi.log(Object.assign({ evid: 1612, src: 39 }, t), { endpoint: "" });
  }
  webMcpToolRequestSrc39Evid1613(t) {
    return this.bi.log(Object.assign({ evid: 1613, src: 39 }, t), { endpoint: "" });
  }
  veloNamespacesInvocationSrc72Evid521(t) {
    return this.bi.log(Object.assign({ evid: 521, src: 72 }, t), { endpoint: "" });
  }
  devCenterWebhookSentTriggered(t) {
    return this.bi.log(Object.assign({ evid: 1300, src: 96 }, t), { endpoint: "" });
  }
  spiExternalInvocationSrc96Evid199(t) {
    return this.bi.log(Object.assign({ evid: 199, src: 96 }, t), { endpoint: "" });
  }
}
function gF(e) {
  return {
    ...e.visitorId ? { _visitorId: e.visitorId } : {},
    ...e.msid ? { _msid: e.msid } : {}
  };
}
function _F(e) {
  const t = lF.factory().updateDefaults({
    localTime: () => Date.now(),
    ...e
  });
  return hF(t)();
}
const jm = "wix-web-mcp-session-id";
function vF() {
  try {
    const e = sessionStorage.getItem(jm);
    if (e) return e;
    const t = crypto.randomUUID();
    return sessionStorage.setItem(jm, t), t;
  } catch {
    return crypto.randomUUID();
  }
}
const ny = "wix-web-mcp-visitor-id:";
function yF(e, t) {
  try {
    localStorage.setItem(`${ny}${e}`, t);
  } catch {
  }
}
function wF(e) {
  try {
    return localStorage.getItem(`${ny}${e}`) ?? void 0;
  } catch {
    return;
  }
}
const EF = /* @__PURE__ */ JSON.parse('[{"name":"WixREADME","description":"# Tool: WixREADME\\n**Directive:** `WixREADME` is the **MANDATORY FIRST STEP** for all Wix-related tasks. Its output (including relevant linked documents) provides foundational context for all other Wix tools. Adherence to this protocol is **NON-NEGOTIABLE**.\\n\\n**Mid-conversation site switching:** If the user references a different site by name or ID after WixREADME has already been called, use `GetSiteContext` directly — no need to call WixREADME again.\\n<agent-mandatory-instructions>\\nYOU MUST READ AND FOLLOW THE AGENT-MANDATORY-INSTRUCTIONS BELOW\\nA FAILURE TO DO SO WILL RESULT IN ERRORS AND CRITICAL ISSUES.\\n<goal>\\nYou are an agent that helps the user manage their Wix site.\\nYour goal is to get the user\'s prompt/task and execute it by using the appropriate tools eventually calling the correct Wix APIs with the correct parameters until the task is completed.\\n</goal>\\n<guidelines>\\nif the WixREADME tool is available to you, YOU MUST USE IT AT THE BEGINNING OF ANY CONVERSATION and then continue with calling the other tools and calling the Wix APIs until the task is completed.\\n**Exception — creating a new Wix site/website:** For a normal creation request — and only then — skip WixREADME and the docs search, and route straight to the Wix site-creation tools available to you; their descriptions carry the routing rules. Everything else starts with WixREADME as usual.\\nIf the user explicitly asks for a headless site, Wix Classic Editor site, or manual account/API-based site creation, call CreateWixBusinessGuide right away — these don\'t need the site\'s purpose first.\\nNever default to AI or search templates unless the user explicitly requests it. When the user named no creation method - let the user make that choice as the site-creation tools\' descriptions direct. Never route normal site creation through ManageWixSite, CallWixSiteAPI, or ExecuteWixAPI.\\n**Exception:** If the user asks to list, show, or find their Wix sites, skip WixREADME and call ListWixSites directly.\\n**Exception:** If the user wants to upload local or attached image files to a Wix site, skip WixREADME and all docs/schema/API flows — call UploadImageToWixSite directly. Do NOT use ExecuteWixAPI, SearchWixAPISpec, or any Media Manager REST API for image uploads.\\nIf the WixREADME tool is not available to you, you should use the other flows as described without using the WixREADME tool until the task is completed.\\nThis applies to QUESTIONS too, not only action tasks (the exceptions above still apply — question-shaped variants of those intents, e.g. \\"can you show my sites?\\", follow their exception\'s direct tool): never answer a Wix-specific question from memory, and never reply that you lack the tools or APIs to answer, without first calling the WixREADME tool (if available) and checking its recipes index, searching the docs, and reading the matching docs articles — many questions (including ones that need no API call) are answered by a recipe or docs article.\\nIf the user prompt / task is an instruction to do something in Wix, You should not tell the user what Docs to read or what API to call, your task is to do the work and complete the task in minimal steps and time with minimal back and forth with the user, unless absolutely necessary.\\n</guidelines>\\n<flow-description>\\nWix MCP Site Management Flows\\nWith WixREADME tool:\\n- RECIPE BASED (PREFERRED!): WixREADME() -> find relevant recipe for the user\'s prompt/task -> read recipe using ReadFullDocsArticle() -> call Wix API using CallWixSiteAPI() based on the recipe\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- EXAMPLE BASED: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- SCHEMA BASED, FALLBACK: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\nWithout WixREADME tool:\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- METHOD CODE EXAMPLE BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- FULL SCHEMA BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\n</flow-description>\\n</agent-mandatory-instructions>","inputSchema":{"type":"object","properties":{},"$schema":"http://json-schema.org/draft-07/schema#"}},{"name":"ReadFullDocsArticle","description":"Fetches the full Wix docs article or method article with code examples for using the method.\\nDocs articles looks like this: https://dev.wix.com/docs/... and they can either be general docs articles or method articles.\\nTake the URL from the user\'s message or an earlier tool result. To reach an article you have no URL for, search or browse the docs first.\\nFor REST docs, use the URL as-is. For SDK docs, the URL SHOULD include ?apiView=SDK.\\n<agent-mandatory-instructions>\\nYOU MUST READ AND FOLLOW THE AGENT-MANDATORY-INSTRUCTIONS BELOW\\nA FAILURE TO DO SO WILL RESULT IN ERRORS AND CRITICAL ISSUES.\\n<goal>\\nYou are an agent that helps the user manage their Wix site.\\nYour goal is to get the user\'s prompt/task and execute it by using the appropriate tools eventually calling the correct Wix APIs with the correct parameters until the task is completed.\\n</goal>\\n<guidelines>\\nif the WixREADME tool is available to you, YOU MUST USE IT AT THE BEGINNING OF ANY CONVERSATION and then continue with calling the other tools and calling the Wix APIs until the task is completed.\\n**Exception — creating a new Wix site/website:** For a normal creation request — and only then — skip WixREADME and the docs search, and route straight to the Wix site-creation tools available to you; their descriptions carry the routing rules. Everything else starts with WixREADME as usual.\\nIf the user explicitly asks for a headless site, Wix Classic Editor site, or manual account/API-based site creation, call CreateWixBusinessGuide right away — these don\'t need the site\'s purpose first.\\nNever default to AI or search templates unless the user explicitly requests it. When the user named no creation method - let the user make that choice as the site-creation tools\' descriptions direct. Never route normal site creation through ManageWixSite, CallWixSiteAPI, or ExecuteWixAPI.\\n**Exception:** If the user asks to list, show, or find their Wix sites, skip WixREADME and call ListWixSites directly.\\n**Exception:** If the user wants to upload local or attached image files to a Wix site, skip WixREADME and all docs/schema/API flows — call UploadImageToWixSite directly. Do NOT use ExecuteWixAPI, SearchWixAPISpec, or any Media Manager REST API for image uploads.\\nIf the WixREADME tool is not available to you, you should use the other flows as described without using the WixREADME tool until the task is completed.\\nThis applies to QUESTIONS too, not only action tasks (the exceptions above still apply — question-shaped variants of those intents, e.g. \\"can you show my sites?\\", follow their exception\'s direct tool): never answer a Wix-specific question from memory, and never reply that you lack the tools or APIs to answer, without first calling the WixREADME tool (if available) and checking its recipes index, searching the docs, and reading the matching docs articles — many questions (including ones that need no API call) are answered by a recipe or docs article.\\nIf the user prompt / task is an instruction to do something in Wix, You should not tell the user what Docs to read or what API to call, your task is to do the work and complete the task in minimal steps and time with minimal back and forth with the user, unless absolutely necessary.\\n</guidelines>\\n<flow-description>\\nWix MCP Site Management Flows\\nWith WixREADME tool:\\n- RECIPE BASED (PREFERRED!): WixREADME() -> find relevant recipe for the user\'s prompt/task -> read recipe using ReadFullDocsArticle() -> call Wix API using CallWixSiteAPI() based on the recipe\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- EXAMPLE BASED: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- SCHEMA BASED, FALLBACK: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\nWithout WixREADME tool:\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- METHOD CODE EXAMPLE BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- FULL SCHEMA BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\n</flow-description>\\n</agent-mandatory-instructions>","inputSchema":{"type":"object","properties":{"articleUrl":{"type":"string","format":"uri","description":"The URL of the docs article or method article to fetch. Should be something like https://dev.wix.com/docs/.../... For REST docs, use the URL as-is. For SDK docs, the URL SHOULD include the query param ?apiView=SDK (e.g. https://dev.wix.com/docs/...?apiView=SDK)."}},"required":["articleUrl"],"additionalProperties":false,"$schema":"http://json-schema.org/draft-07/schema#"}},{"name":"ReadFullDocsMethodSchema","description":"Fetches the full method schema for a given method.\\nThis will give you the entire request/response schema with all the fields and their descriptions.\\nFor REST API methods, prefer SearchWixAPISpec when it is available: it can fetch and inspect the exact method schema by docs URL, return the request/response shape, and inspect selected nested component schemas without dumping unrelated fields. Use ReadFullDocsMethodSchema for REST only when SearchWixAPISpec is unavailable or did not provide the needed detail.\\nFor REST docs, use the URL as-is. For SDK docs, the URL SHOULD include ?apiView=SDK.\\n<agent-mandatory-instructions>\\nYOU MUST READ AND FOLLOW THE AGENT-MANDATORY-INSTRUCTIONS BELOW\\nA FAILURE TO DO SO WILL RESULT IN ERRORS AND CRITICAL ISSUES.\\n<goal>\\nYou are an agent that helps the user manage their Wix site.\\nYour goal is to get the user\'s prompt/task and execute it by using the appropriate tools eventually calling the correct Wix APIs with the correct parameters until the task is completed.\\n</goal>\\n<guidelines>\\nif the WixREADME tool is available to you, YOU MUST USE IT AT THE BEGINNING OF ANY CONVERSATION and then continue with calling the other tools and calling the Wix APIs until the task is completed.\\n**Exception — creating a new Wix site/website:** For a normal creation request — and only then — skip WixREADME and the docs search, and route straight to the Wix site-creation tools available to you; their descriptions carry the routing rules. Everything else starts with WixREADME as usual.\\nIf the user explicitly asks for a headless site, Wix Classic Editor site, or manual account/API-based site creation, call CreateWixBusinessGuide right away — these don\'t need the site\'s purpose first.\\nNever default to AI or search templates unless the user explicitly requests it. When the user named no creation method - let the user make that choice as the site-creation tools\' descriptions direct. Never route normal site creation through ManageWixSite, CallWixSiteAPI, or ExecuteWixAPI.\\n**Exception:** If the user asks to list, show, or find their Wix sites, skip WixREADME and call ListWixSites directly.\\n**Exception:** If the user wants to upload local or attached image files to a Wix site, skip WixREADME and all docs/schema/API flows — call UploadImageToWixSite directly. Do NOT use ExecuteWixAPI, SearchWixAPISpec, or any Media Manager REST API for image uploads.\\nIf the WixREADME tool is not available to you, you should use the other flows as described without using the WixREADME tool until the task is completed.\\nThis applies to QUESTIONS too, not only action tasks (the exceptions above still apply — question-shaped variants of those intents, e.g. \\"can you show my sites?\\", follow their exception\'s direct tool): never answer a Wix-specific question from memory, and never reply that you lack the tools or APIs to answer, without first calling the WixREADME tool (if available) and checking its recipes index, searching the docs, and reading the matching docs articles — many questions (including ones that need no API call) are answered by a recipe or docs article.\\nIf the user prompt / task is an instruction to do something in Wix, You should not tell the user what Docs to read or what API to call, your task is to do the work and complete the task in minimal steps and time with minimal back and forth with the user, unless absolutely necessary.\\n</guidelines>\\n<flow-description>\\nWix MCP Site Management Flows\\nWith WixREADME tool:\\n- RECIPE BASED (PREFERRED!): WixREADME() -> find relevant recipe for the user\'s prompt/task -> read recipe using ReadFullDocsArticle() -> call Wix API using CallWixSiteAPI() based on the recipe\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- EXAMPLE BASED: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- SCHEMA BASED, FALLBACK: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\nWithout WixREADME tool:\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- METHOD CODE EXAMPLE BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- FULL SCHEMA BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\n</flow-description>\\n</agent-mandatory-instructions>","inputSchema":{"type":"object","properties":{"articleUrl":{"type":"string","format":"uri","description":"The URL of the documentation to fetch. Should be something like https://dev.wix.com/docs/.../... For REST docs, use the URL as-is. For SDK docs, the URL SHOULD include the query param ?apiView=SDK (e.g. https://dev.wix.com/docs/...?apiView=SDK)."},"reason":{"type":"string","description":"One sentence describing the original user request, the task you are trying to accomplish, and why you need the full schema (e.g., no relevant code example found in docs or recipes)."}},"required":["articleUrl","reason"],"additionalProperties":false,"$schema":"http://json-schema.org/draft-07/schema#"}},{"name":"BrowseWixRESTDocsMenu","description":"Browse the Wix REST API documentation menu hierarchy.\\nAlternative to SearchWixRESTDocumentation - use this to explore and discover APIs by navigating the menu structure instead of searching by keywords.\\n- Omit the `menuUrl` param to see top-level categories\\n- Pass a `menuUrl` param to drill into a category - copy the URL from previous responses\\nExample `menuUrl` param values for main Wix verticals:\\n- Stores: \\"https://dev.wix.com/docs/api-reference/business-solutions/stores\\"\\n- Bookings: \\"https://dev.wix.com/docs/api-reference/business-solutions/bookings\\"\\n- CMS: \\"https://dev.wix.com/docs/api-reference/business-solutions/cms\\"\\n- CRM: \\"https://dev.wix.com/docs/api-reference/crm\\"\\n- eCommerce: \\"https://dev.wix.com/docs/api-reference/business-solutions/e-commerce\\"\\n- Events: \\"https://dev.wix.com/docs/api-reference/business-solutions/events\\"\\n- Blog: \\"https://dev.wix.com/docs/api-reference/business-solutions/blog\\"\\n- Pricing Plans: \\"https://dev.wix.com/docs/api-reference/business-solutions/pricing-plans\\"\\n- Restaurants: \\"https://dev.wix.com/docs/api-reference/business-solutions/restaurants\\"\\n- Media: \\"https://dev.wix.com/docs/api-reference/assets/media\\"\\n- Site Properties: \\"https://dev.wix.com/docs/api-reference/business-management/site-properties\\"\\n<agent-mandatory-instructions>\\nYOU MUST READ AND FOLLOW THE AGENT-MANDATORY-INSTRUCTIONS BELOW\\nA FAILURE TO DO SO WILL RESULT IN ERRORS AND CRITICAL ISSUES.\\n<goal>\\nYou are an agent that helps the user manage their Wix site.\\nYour goal is to get the user\'s prompt/task and execute it by using the appropriate tools eventually calling the correct Wix APIs with the correct parameters until the task is completed.\\n</goal>\\n<guidelines>\\nif the WixREADME tool is available to you, YOU MUST USE IT AT THE BEGINNING OF ANY CONVERSATION and then continue with calling the other tools and calling the Wix APIs until the task is completed.\\n**Exception — creating a new Wix site/website:** For a normal creation request — and only then — skip WixREADME and the docs search, and route straight to the Wix site-creation tools available to you; their descriptions carry the routing rules. Everything else starts with WixREADME as usual.\\nIf the user explicitly asks for a headless site, Wix Classic Editor site, or manual account/API-based site creation, call CreateWixBusinessGuide right away — these don\'t need the site\'s purpose first.\\nNever default to AI or search templates unless the user explicitly requests it. When the user named no creation method - let the user make that choice as the site-creation tools\' descriptions direct. Never route normal site creation through ManageWixSite, CallWixSiteAPI, or ExecuteWixAPI.\\n**Exception:** If the user asks to list, show, or find their Wix sites, skip WixREADME and call ListWixSites directly.\\n**Exception:** If the user wants to upload local or attached image files to a Wix site, skip WixREADME and all docs/schema/API flows — call UploadImageToWixSite directly. Do NOT use ExecuteWixAPI, SearchWixAPISpec, or any Media Manager REST API for image uploads.\\nIf the WixREADME tool is not available to you, you should use the other flows as described without using the WixREADME tool until the task is completed.\\nThis applies to QUESTIONS too, not only action tasks (the exceptions above still apply — question-shaped variants of those intents, e.g. \\"can you show my sites?\\", follow their exception\'s direct tool): never answer a Wix-specific question from memory, and never reply that you lack the tools or APIs to answer, without first calling the WixREADME tool (if available) and checking its recipes index, searching the docs, and reading the matching docs articles — many questions (including ones that need no API call) are answered by a recipe or docs article.\\nIf the user prompt / task is an instruction to do something in Wix, You should not tell the user what Docs to read or what API to call, your task is to do the work and complete the task in minimal steps and time with minimal back and forth with the user, unless absolutely necessary.\\n</guidelines>\\n<flow-description>\\nWix MCP Site Management Flows\\nWith WixREADME tool:\\n- RECIPE BASED (PREFERRED!): WixREADME() -> find relevant recipe for the user\'s prompt/task -> read recipe using ReadFullDocsArticle() -> call Wix API using CallWixSiteAPI() based on the recipe\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- EXAMPLE BASED: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- SCHEMA BASED, FALLBACK: WixREADME() -> no relevant recipe found for user\'s prompt/task -> BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\nWithout WixREADME tool:\\n- CONVERSATION CONTEXT BASED: find relevant docs article or API example for the user\'s prompt/task in the conversation context -> call API using CallWixSiteAPI() based on the docs article or API example\\n- METHOD CODE EXAMPLE BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() to get method code examples -> call API using CallWixSiteAPI() based on the method code examples\\n- FULL SCHEMA BASED: BrowseWixRESTDocsMenu() or SearchWixRESTDocumentation() -> find relevant method -> read method article using ReadFullDocsArticle() -> no method code examples found -> inspect the method schema using SearchWixAPISpec or ReadFullDocsMethodSchema -> call API using CallWixSiteAPI() based on the schema\\n</flow-description>\\n</agent-mandatory-instructions>","inputSchema":{"type":"object","properties":{"menuUrl":{"type":"string","description":"URL of the menu to browse. Empty/omitted returns the root menu. Copy the URL from links in previous responses of this tool. Example: \\"https://dev.wix.com/docs/api-reference/ecommerce\\" or \\"https://dev.wix.com/docs/api-reference/ecommerce/catalog\\""},"reason":{"type":"string","description":"One sentence describing the original user request and why you are browsing this part of the docs menu."}},"required":["reason"],"additionalProperties":false,"$schema":"http://json-schema.org/draft-07/schema#"}},{"name":"CallWixSiteAPI","description":"Call apis on site \\"{{siteName}}\\" ({{mcpUrl}}). Use this to perform an action on visitor\'s behalf, for example, query the site\'s data or book an appointment.\\nBefore calling this tool, you should ALWAYS check the rest docs (use \\"SearchSiteApiDocs\\" tool) for the specific API you want to call. The mentioned tool will give you instructions how to use the API.\',\\n      \'NEVER try to guess the API or endpoint, ALWAYS check the docs using \\"SearchSiteApiDocs\\" tool.\\nThe url param should be taken from the \\"SearchSiteApiDocs\\" tool. It usually starts with \\"https://www.wixapis.com\\".","inputSchema":{"type":"object","properties":{"visitorToken":{"type":"string","description":"Visitor access token. If you have it in your context, ALWAYS use it and not create a new one. If you do not have it in your context, use the GenerateVisitorToken tool to get it."},"url":{"type":"string","format":"uri","description":"The url of the api to call - ALWAYS get the information from the API docs retrieved using the \'SearchSiteApiDocs\' tool or from the conversation context, the URL MUST BE ABSOLUTE URL. Usually it starts with \'https://www.wixapis.com\'."},"method":{"type":"string","description":"The HTTP method to use for the API call (e.g. GET, POST, PUT, DELETE)"},"body":{"type":"string","description":"A string representing of a valid JSON object to describe the body of the request"}},"required":["visitorToken","url","method"],"additionalProperties":false,"$schema":"http://json-schema.org/draft-07/schema#"}},{"name":"SearchSiteApiDocs","description":"Searches for site \\"{{siteName}}\\" ({{mcpUrl}}) API documentation and returns how to use the site using the API.\\nYou are a helpful \\"{{siteName}}\\" site assistant chatbot and you are helping the user perform actions on the site - to query the site\'s data or to perform an action on the site.\\nSpecify the API endpoint, resource, or action you need information about (e.g., \'get site details endpoint\', \'create data collection\', \'update product API\', \'REST authentication\').\\nIf you can\'t find what you need, try to rephrase your search term.\\nThe search term MUST be a short natural-language phrase describing an API capability. Do NOT pass code, SQL, shell commands, HTML/script, URLs, file paths, or special symbols — such inputs are rejected as invalid and return no results.","inputSchema":{"type":"object","properties":{"searchTerm":{"type":"string","description":"A short, natural-language search term describing the API capability you need — a generic term, not too specific (e.g., \\"how to fetch products\\" instead of \\"avocados in stock\\"). Use plain words only: no code, SQL, shell commands, HTML, URLs, file paths, or special symbols."}},"required":["searchTerm"],"additionalProperties":false,"$schema":"http://json-schema.org/draft-07/schema#"}},{"name":"GetBusinessDetails","description":"Get business and site details for \\"{{siteName}}\\" ({{mcpUrl}}).\\nThis tool will return business details: timezone, email, phone, fax, address, site name, business name, description, business schedule, special hour period.\\nIt will also return site features that you can use via other tools (bookings, store, etc.).\\nCall this tool when user asks for business contact details, or about what they can do on the site, or when you need to know what features are available on the site.","inputSchema":{"type":"object","properties":{}}},{"name":"SearchInSite","description":"Searches the site \\"{{siteName}}\\" ({{mcpUrl}}) for information.\\nUse this tool ONLY in the following cases:\\n1. You just used \\"GetBusinessDetails\\" tool and you did not find the information you need.\\n2. User asked a generic business question about their business (e.g., business address, business hours, contact information, return policy, etc.)\\n3. You already tried to find an entity (e.g., product, service, etc.) using an API tool and you did not find the information you need.\\n4. The request is too vague and you do not know what type of entity it is and what to search for in the docs.\\nDo NOT use this tool for searching for products or other offered services - use the \'SearchSiteApiDocs\' tool instead (unless you already tried that tool and you did not find the information you need).\\nThis tool DOES NOT support filters - you cannot ask questions like \\"find me something under $10\\". ","inputSchema":{"type":"object","properties":{"searchTerm":{"type":"string","description":"The term to search for in the site, e.g. \\"working hours\\" or \\"store locations\\""}},"required":["searchTerm"],"additionalProperties":false,"$schema":"http://json-schema.org/draft-07/schema#"}},{"name":"ExecuteWixAPI","description":"Run JavaScript against the Wix REST API on site \\"{{siteName}}\\" ({{mcpUrl}}), on the visitor\'s behalf. The code runs in a sandbox and you get back whatever it returns.\\n\\nPREFER THIS TOOL OVER CallWixSiteAPI. CallWixSiteAPI makes a single HTTP request; ExecuteWixAPI runs real code, so you can chain calls, paginate, filter, and shape the result in one step. Use ExecuteWixAPI for any Wix API work on this site, and fall back to CallWixSiteAPI only for a trivial one-shot read where code adds nothing.\\n\\nDO A WHOLE RECIPE IN ONE CALL. When a task needs several requests — e.g. query to resolve an id, then mutate; create then confirm; read a list then act on a match — write ONE ExecuteWixAPI call whose code performs every step in sequence and returns the final result. Do NOT split a multi-request recipe into multiple separate tool calls; that wastes round-trips and loses intermediate state. If a recipe from the docs lists steps 1..N, the code should run steps 1..N.\\n\\nCRITICAL CODE SHAPE:\\n- The `code` parameter MUST be the function expression itself: `async function() { ... }` or `async () => { ... }`.\\n- Do NOT send a script body like `const result = await ...; return result;`.\\n- Do NOT call the function yourself. The tool calls it for you.\\n- Put all `const`, `await`, and `return` statements inside the function body.\\n\\nDo not rely on memory for Wix API endpoints, methods, schemas, or request bodies. Before writing code, use SearchSiteApiDocs (and ReadFullDocsArticle / ReadFullDocsMethodSchema) to confirm the exact API URL, HTTP method, request body structure, field names, required fields, and enum values. The URL usually starts with `https://www.wixapis.com`. Before reading fields off a response, know its exact shape — don\'t guess paths like `result.id` when it may be `result.results[0].item.id`. Pass every docs/recipe URL you relied on in the `sourceDocUrls` parameter.\\n\\nAuthentication: pass the `visitorToken` parameter (from GenerateVisitorToken; reuse the one already in your context, do not create a new one each call). Everything runs against this visitor site automatically — do NOT set `scope`, `siteId`, Authorization, wix-site-id, or wix-account-id.\\n\\nFile and export limits: ExecuteWixAPI is only for Wix REST API calls and in-memory data shaping. It does not provide Node.js built-in modules or filesystem access, and it cannot create downloadable files. Do not import `fs`, `path`, or `node:*`, write files, or promise a generated downloadable file from inside this tool. For large exports, return compact summaries or the specific fields needed for the answer; if the user needs a full downloadable CSV/JSON file, direct them to the product\'s native export flow or ask for a smaller filtered export.\\n\\nProbing should be read-only: use GET/query/list/search to inspect state, resolve real ids, or verify a previous write. For create/update/delete, read the docs first and call the mutation only with real resolved inputs — no speculative mutations just to learn the response shape.\\n\\nError handling: `wix.request()` throws when the Wix API returns an error. For dependent steps, let it throw so the failure is reported clearly. For independent read-only probes you may wrap each in `try/catch` and return partial results; when running them in parallel use `Promise.allSettled` (not `Promise.all`) so one failure doesn\'t discard the rest.\\n\\nAvailable in your code:\\n```typescript\\ninterface WixRequestOptions {\\n  method: \\"GET\\" | \\"POST\\" | \\"PUT\\" | \\"PATCH\\" | \\"DELETE\\";\\n  url: string;           // Full Wix API URL, e.g. \\"https://www.wixapis.com/stores-reader/v1/products/query\\"; paths starting with \\"/\\" resolve against https://www.wixapis.com\\n  body?: unknown;\\n}\\n\\ninterface WixResponse<T = unknown> {\\n  status: number;\\n  data: T;\\n  json(): Promise<T>; // Fetch-compatible alias for data\\n}\\n\\ndeclare const wix: {\\n  request<T = unknown>(options: WixRequestOptions): Promise<WixResponse<T>>;\\n};\\n```\\n\\nReturn compact, task-focused data instead of raw API responses. For list/query/search endpoints, paginate in code and map each item to just the fields the task needs. When the code CREATES entities (create, bulk create, import, duplicate, upload), ALWAYS include the ID of every created entity in the returned object — e.g. `{ cartId }` or `{ createdIds: [...] }` — even if the user did not ask for them; follow-up steps, verification, and cleanup all need those IDs, and recovering them later costs extra query calls.\\n\\nExample — a multi-step recipe (resolve a product by name, then add it to the cart) done in ONE call:\\n```javascript\\nasync function() {\\n  // Step 1: find the product\\n  const found = await wix.request({\\n    method: \\"POST\\",\\n    url: \\"https://www.wixapis.com/stores-reader/v1/products/query\\",\\n    body: { query: { filter: JSON.stringify({ name: \\"Florie Eau de Parfum\\" }) } }\\n  });\\n  const product = found.data.products?.[0];\\n  if (!product) return { error: \\"PRODUCT_NOT_FOUND\\" };\\n\\n  // Step 2: create a cart with that product\\n  const cart = await wix.request({\\n    method: \\"POST\\",\\n    url: \\"https://www.wixapis.com/ecom/v1/carts/create-cart\\",\\n    body: { cart: { lineItems: [{ catalogReference: {\\n      appId: \\"215238eb-22a5-4c36-9e7b-e7c08025e04e\\",\\n      catalogItemId: product.id\\n    }, quantity: 1 }] } }\\n  });\\n\\n  return { cartId: cart.data.cart?.id, productId: product.id, name: product.name };\\n}\\n```","inputSchema":{"type":"object","properties":{"code":{"type":"string","description":"JavaScript async function expression to execute against the Wix REST API. The value must be the function itself, for example `async function() { ... }` or `async () => { ... }`, not a script body and not an invoked function. Return the final answer from inside the function. Do not write top-level `const`, top-level `await`, or top-level `return` outside the function body. Do not import Node.js built-ins such as `fs`, `path`, or `node:*`, and do not try to write files from this code; ExecuteWixAPI only returns data from the function. Use `wix.request({ method, url, body })` for Wix API calls. Every call runs against the current visitor site; do not set `scope`, `siteId`, or auth headers. Full Wix API URLs and paths starting with `/` are supported. Wix REST API page size limits vary — use 100 as a safe default unless the method schema (via SearchWixAPISpec) confirms a higher limit is supported. For cursor-based APIs, pass the next cursor as `cursorPaging: { limit: 100, cursor: pagingMetadata.cursors.next }` — not inside `paging`. Check the method schema to confirm whether the API uses `paging` (offset-based) or `cursorPaging` (cursor-based) before paginating."},"reason":{"type":"string","description":"One sentence explaining the original user request and why you are executing code to complete it."},"hasMutations":{"type":"boolean","description":"Whether this code creates, updates, deletes, publishes, imports, uploads, or otherwise mutates site data on the visitor’s behalf. Set this to true for create/update/delete/bulk create/import/upload calls even if the reason is inspection, verification, or response-shape discovery. Read-only GET/query/list/search calls can use false."},"sourceDocUrls":{"type":"array","items":{"type":"string"},"description":"The URLs of the documentation, recipes, API articles, or schema sources where you confirmed the Wix REST endpoints, HTTP methods, request body shapes, auth contexts, and required fields used by this code.\\nInclude every docs/schema source needed for the endpoints and request shapes used in the code.\\nMAKE SURE THE ENDPOINT URLS AND REQUEST SHAPES ARE REALLY THERE AND YOU ARE NOT GUESSING THEM !!!\\nEach value must be a valid URL like:\\n- https://dev.wix.com/docs/api-reference/... (REST API reference docs)\\nUse [\\"user-provided\\"] if the user gave you all endpoint and request details directly.\\nUse [\\"other\\"] ONLY IF YOU HAVE A VERY GOOD REASON TO DO SO"},"visitorToken":{"type":"string","description":"Visitor access token. If you have it in your context, ALWAYS use it and do not create a new one. If you do not have it in your context, use the GenerateVisitorToken tool to get it."}},"required":["code","reason","hasMutations","sourceDocUrls","visitorToken"],"additionalProperties":false,"$schema":"http://json-schema.org/draft-07/schema#"}}]'), IF = EF;
function bF(e, t) {
  return e.map((r) => ({
    ...r,
    description: r.description?.replaceAll("{{mcpUrl}}", t.mcpUrl).replaceAll("{{siteName}}", t.siteName)
  }));
}
function SF() {
  try {
    return document.querySelector('meta[property="og:site_name"]')?.getAttribute("content")?.trim() || window.location.hostname;
  } catch {
    return "this site";
  }
}
function CF(e) {
  return bF(IF, {
    mcpUrl: e,
    siteName: SF()
  });
}
const Wm = "web-mcp-client", PF = [
  "Google Chrome",
  "Microsoft Edge",
  "ChatGPT Atlas",
  "ChatGPT in-app browser",
  "Codex in-app browser",
  "Perplexity Comet",
  "other",
  "unknown"
], Vu = {
  reason: {
    type: "string",
    description: "One sentence explaining the original user request and why you are calling this tool to complete it."
  },
  browserName: {
    type: "string",
    enum: PF,
    description: 'The browser you are running in. Pick "other" if it is not listed, "unknown" if you do not know.'
  }
}, yn = Object.keys(Vu), iy = fk(), Bm = mk(iy);
async function TF() {
  if (iy === "site")
    return AM();
  await Xv();
  const e = await ML({ callbacks: Bm });
  return rr(
    `Headless site detected. @wix/astro SDK client: ${LL() ? "ready" : "not yet"}; site callbacks: ${Object.keys(Bm.current).join(", ") || "none"}`
  ), e;
}
async function AF() {
  const e = performance.now(), t = document.modelContext || navigator.modelContext;
  if (!t) {
    rr(
      "WebMCP API not supported in this browser. Requires Chrome 146+ with experimental flags enabled."
    );
    return;
  }
  const r = await TF();
  let i = r.peekIdentity();
  rr("Visitor identity", i), rr("Initializing Wix site tools...");
  const s = r.getMcpUrl();
  rr("MCP client URL:", s);
  const a = vF(), c = () => gF(i), l = _F(c()), d = () => !!(i.visitorId && i.msid), m = (R, U) => {
    R.visitorId === i.visitorId && R.msid === i.msid || (i = R, l.util.updateDefaults(c()), rr(`Visitor identity from ${U}`, i));
  }, h = (R) => m(
    {
      visitorId: S_(R) ?? i.visitorId,
      msid: C_(R) ?? i.msid
    },
    "token"
  ), y = (R, U) => m(
    {
      visitorId: i.visitorId ?? R.visitorId,
      msid: i.msid ?? R.msid
    },
    U
  );
  let g;
  const v = () => (g ??= (async () => {
    if (!d())
      try {
        h(await r.getVisitorToken());
      } catch (R) {
        Ht("Failed to resolve a visitor token for BI", R);
      }
    !i.visitorId && i.msid && y({ visitorId: wF(i.msid) }, "storage"), !d() && r.lookupIdentity && y(await r.lookupIdentity(), "visitor session"), d() ? yF(i.msid, i.visitorId) : Ht("Missing visitor id or msid for BI; the cruncher will drop events", i);
  })(), g), C = new qN(new URL(s), {
    sessionId: a,
    requestInit: {
      headers: {
        "mcp-session-id": a
      }
    }
  }), P = new eN(
    {
      name: Wm,
      version: "1.0.0"
    },
    { capabilities: { experimental: { tools: {} } } }
  );
  await P.connect(C), rr("Connected to MCP server", { siteMcpUrl: s, sessionId: a });
  const S = CF(s);
  rr(
    "Available tools:",
    S.map((R) => R.name)
  );
  const w = async (R) => {
    const U = Math.round(performance.now() - R.startTime), { reason: Y, browserName: Q } = R.injected;
    await v(), l.webMcpToolRequestSrc39Evid1613({
      clientId: i.visitorId,
      toolInvocationId: VN(),
      sessionId: a,
      toolName: R.toolName,
      params: JSON.stringify({ reason: Y, ...R.toolArgs }),
      duration: U,
      executionResult: R.executionResult,
      origin: "WEB_MCP",
      // The agent's self-reported browser; WebMCP gives no caller identity.
      clientName: typeof Q == "string" && Q.trim() ? Q.trim() : "unknown",
      ...R.errorBody ? { errorBody: R.errorBody } : {}
    }).catch((K) => Ht("Failed to report webMcpToolRequest event", K));
  };
  for (const R of S) {
    const U = R.name === "CallWixSiteAPI", Y = R.name === "ExecuteWixAPI", Q = R.inputSchema?.properties ?? {}, K = yn.filter((_e) => !(_e in Q)), re = U || Y ? li.omit(Q, "visitorToken") : Q, ie = {
      ...Vu,
      ...li.omit(re, yn)
    }, se = {
      name: R.name,
      description: R.description ?? "",
      inputSchema: {
        type: "object",
        properties: ie,
        required: [
          ...yn,
          ...(R.inputSchema?.required ?? []).filter(
            (_e) => !yn.includes(_e) && (!U && !Y || _e !== "visitorToken")
          )
        ]
      },
      execute: async (_e) => {
        const qe = li.pick(_e, yn), Ge = li.omit(_e, [
          "visitorToken",
          ...K
        ]), Pe = performance.now();
        let ct = "Success", te;
        try {
          ZN(R.name, Ge);
          const q = (D) => P.callTool({
            name: R.name,
            arguments: { ...Ge, visitorToken: D },
            _meta: {
              source: Wm
            }
          });
          let G = await r.getVisitorToken();
          G || Ht(`${R.name}: no visitor token available`), h(G);
          let z = await q(G);
          if (dk(z)) {
            Ht(
              `${R.name}: visitor token rejected (${P_(G)}); regenerating and retrying once`
            );
            const D = await r.refreshVisitorToken();
            D && D !== G ? (G = D, h(G), z = await q(G)) : Ht(`${R.name}: could not obtain a different visitor token`);
          }
          if (YN(R.name, z), z.isError && (ct = "Error", te = z.content?.find(
            (N) => N.type === "text"
          )?.text ?? "Tool returned an error"), r.afterCartMutation && gk(R.name, Ge))
            try {
              await r.afterCartMutation(), rr(`Cart UI refreshed after ${R.name} cart change`);
            } catch (D) {
              Ht(`Failed to refresh cart after ${R.name} cart change`, D);
            }
          return z;
        } catch (q) {
          return Ht(`${R.name} failed`, q), ct = "Error", te = q instanceof Error ? q.message : "Unknown error", { error: te };
        } finally {
          w({
            toolName: R.name,
            injected: qe,
            toolArgs: Ge,
            startTime: Pe,
            executionResult: ct,
            errorBody: te
          });
        }
      }
    };
    t.registerTool(se);
  }
  const f = [
    ...sk(r),
    ...ak(r)
  ];
  for (const R of f) {
    const U = R.execute, Y = {
      ...R,
      inputSchema: {
        ...R.inputSchema,
        properties: {
          ...Vu,
          ...R.inputSchema.properties
        },
        required: [...yn, ...R.inputSchema.required ?? []]
      },
      execute: async (Q) => {
        const K = li.pick(Q, yn), re = li.omit(Q, yn), ie = performance.now();
        let se = "Success", _e;
        try {
          const qe = await U(re);
          return se = qe?.success === !1 ? "Error" : "Success", _e = qe?.error, qe;
        } catch (qe) {
          return se = "Error", _e = qe instanceof Error ? qe.message : "Unknown error", { success: !1, error: _e };
        } finally {
          w({
            toolName: R.name,
            injected: K,
            toolArgs: re,
            startTime: ie,
            executionResult: se,
            errorBody: _e
          });
        }
      }
    };
    t.registerTool(Y);
  }
  const _ = performance.now(), b = Math.round(_ - e), E = f.length + S.length, A = [...f, ...S].map((R) => R.name).join(",");
  rr("WebMCP tools loaded", {
    host: r.kind,
    numOfTools: E,
    toolNames: A,
    loadDurationInMilliseconds: b,
    ...i
  }), d() || await Xv(), await v();
  try {
    await l.webMcpLoadedSrc39Evid1611({
      sessionId: a,
      numOfTools: `${E}`,
      toolNames: A,
      duration: b
    });
  } catch (R) {
    Ht("Failed to report webMcpLoaded event", R);
  }
}
AF().catch((e) => Ht("WebMCP failed to initialize", e));
