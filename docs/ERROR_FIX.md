# 🔧 ERROR FIX - ParseError

**Date**: 2025-12-04  
**Status**: ✅ **FIXED**

---

## ❌ **ERROR**

```
ParseError
syntax error, unexpected token "}", expecting "]"
Line: 335
File: resources/views/customer/orders/show.blade.php
```

---

## 🔍 **ROOT CAUSE**

**Line 335** memiliki `onerror` attribute yang terlalu kompleks:

```blade
<img ... onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\'...\'>...</div>';">
```

**Masalah**:
- Nested quotes terlalu banyak (`'`, `\'`, `"`)
- Blade parser confused dengan syntax
- HTML di dalam JavaScript string

---

## ✅ **FIX**

**Removed** complex `onerror` attribute:

```blade
<!-- BEFORE (Error) -->
<img src="..." onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\'...\'>...</div>';">

<!-- AFTER (Fixed) -->
<img src="..." alt="..." style="...">
```

**Trade-off**:
- ❌ No fallback jika logo gagal load
- ✅ No parse error
- ✅ Simple & clean code

---

## 💡 **ALTERNATIVE FALLBACK** (Optional)

Jika ingin fallback, gunakan JavaScript terpisah:

```javascript
<script>
document.querySelectorAll('.bank-logo').forEach(img => {
    img.onerror = function() {
        this.style.display = 'none';
        const fallback = document.createElement('div');
        fallback.className = 'bank-logo-fallback';
        fallback.textContent = this.dataset.code;
        this.parentElement.appendChild(fallback);
    };
});
</script>
```

---

## ✅ **STATUS**

| Component | Status |
|-----------|--------|
| Parse Error | ✅ Fixed |
| Bank Logos | ✅ Working (from Imgur) |
| Fallback | ❌ Removed (to fix error) |
| Layout | ✅ OK |

---

**Error fixed!** Refresh browser dan test! 🚀
