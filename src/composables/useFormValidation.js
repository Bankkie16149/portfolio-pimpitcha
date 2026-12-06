import { onMounted, onUnmounted } from 'vue';

/**
 * Syncs ARIA invalid / describedby states with CSS :user-invalid
 * and provides a lightweight fallback where :user-invalid is unsupported.
 */
export function useFormValidation(formRef) {
  let announcer = null;
  let announceTimer = null;
  let announcedField = null;
  const flagged = new WeakSet();
  const announced = new WeakSet();
  const dirtyState = new WeakMap();

  const supportsUserInvalid = () =>
    typeof CSS !== 'undefined' && CSS.supports && CSS.supports('selector(:user-invalid)');

  const linkError = (el, shown) => {
    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const spokenText = (node) => {
    const copy = node.cloneNode(true);
    copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
    copy.querySelectorAll('[role="img"][aria-label]').forEach((n) => {
      n.replaceWith(`${n.getAttribute('aria-label')}: `);
    });
    return copy.textContent.replace(/\s+/g, ' ').trim();
  };

  const announceError = (el) => {
    if (!announcer) return;
    const error = document.getElementById(el.dataset.error);
    if (!error) return;
    const label = el.labels?.[0] ? `${spokenText(el.labels[0])}: ` : '';
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announcedField = el;
    announceTimer = setTimeout(() => {
      if (announcer) announcer.textContent = label + spokenText(error);
    }, 500);
  };

  const syncAria = (el, shouldAnnounce = false) => {
    if (!el?.matches?.('input, select, textarea')) return;
    const nativeSupport = supportsUserInvalid();
    const invalid = nativeSupport
      ? el.matches(':user-invalid')
      : el.classList.contains('user-invalid-fallback');

    if (invalid) {
      if (shouldAnnounce && !announced.has(el)) {
        announceError(el);
        announced.add(el);
      }
      el.setAttribute('aria-invalid', 'true');
      linkError(el, true);
      flagged.add(el);
    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
      el.setAttribute('aria-invalid', 'false');
      linkError(el, false);
      flagged.delete(el);
      announced.delete(el);
      if (announcedField === el) {
        clearTimeout(announceTimer);
        if (announcer) announcer.textContent = '';
      }
    }
  };

  const updateFallbackState = (el) => {
    const isValid = el.validity.valid;
    el.classList.toggle('user-invalid-fallback', !isValid);
    el.classList.toggle('user-valid-fallback', isValid);
  };

  const onBlur = (e) => {
    const el = e.target;
    if (!el?.matches?.('input, select, textarea')) return;
    if (!supportsUserInvalid()) {
      const state = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
      state.hasBlurred = true;
      dirtyState.set(el, state);
      if (state.hasInteracted) updateFallbackState(el);
    }
    syncAria(el, true);
  };

  const onInput = (e) => {
    const el = e.target;
    if (!el?.matches?.('input, select, textarea')) return;
    if (!supportsUserInvalid()) {
      const state = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
      state.hasInteracted = true;
      dirtyState.set(el, state);
      if (state.hasBlurred) updateFallbackState(el);
    }
    if (el.hasAttribute('aria-invalid')) syncAria(el);
  };

  const onInvalid = (e) => {
    const el = e.target;
    if (!el?.matches?.('input, select, textarea')) return;
    if (!supportsUserInvalid()) {
      dirtyState.set(el, { hasInteracted: true, hasBlurred: true });
      updateFallbackState(el);
    }
    announced.add(el);
    syncAria(el);
  };

  const resetValidation = () => {
    const form = formRef.value;
    if (!form) return;
    setTimeout(() => {
      form.querySelectorAll('input, select, textarea').forEach((el) => {
        dirtyState.delete(el);
        el.classList.remove('user-invalid-fallback', 'user-valid-fallback');
        flagged.delete(el);
        announced.delete(el);
        el.setAttribute('aria-invalid', 'false');
        linkError(el, false);
      });
    });
  };

  onMounted(() => {
    const form = formRef.value;
    if (!form) return;

    announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.classList.add('visually-hidden');
    document.body.append(announcer);

    form.querySelectorAll('input, select, textarea').forEach((el) => syncAria(el));
    form.addEventListener('blur', onBlur, true);
    form.addEventListener('input', onInput);
    form.addEventListener('invalid', onInvalid, true);
  });

  onUnmounted(() => {
    const form = formRef.value;
    if (form) {
      form.removeEventListener('blur', onBlur, true);
      form.removeEventListener('input', onInput);
      form.removeEventListener('invalid', onInvalid, true);
    }
    clearTimeout(announceTimer);
    announcer?.remove();
  });

  return { resetValidation };
}
