<script setup>
import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { useFormValidation } from '../composables/useFormValidation';
import { apiUrl } from '../services/api';

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  email: {
    type: String,
    default: 'hello@pimchanok.design',
  },
});

const emit = defineEmits(['close']);
const dialogRef = ref(null);
const formRef = ref(null);
const { resetValidation } = useFormValidation(formRef);

const form = reactive({
  name: '',
  email: '',
  topic: 'Collaboration',
  message: '',
});

const submitting = ref(false);
const serverError = ref('');
const submittedMessage = ref('');
let pressedOutside = false;

const isOutside = (event, dialog) => {
  const rect = dialog.getBoundingClientRect();
  return (
    event.clientX < rect.left ||
    event.clientX > rect.right ||
    event.clientY < rect.top ||
    event.clientY > rect.bottom
  );
};

const handlePointerDown = (event) => {
  if (!dialogRef.value) return;
  pressedOutside = isOutside(event, dialogRef.value);
};

const handlePointerUp = (event) => {
  if (!dialogRef.value) return;
  if (pressedOutside && isOutside(event, dialogRef.value)) {
    dialogRef.value.close();
  }
  pressedOutside = false;
};

const handleClose = () => {
  if (dialogRef.value) dialogRef.value.returnValue = '';
  serverError.value = '';
  emit('close');
};

async function handleSubmit() {
  serverError.value = '';
  submittedMessage.value = '';

  if (formRef.value && !formRef.value.checkValidity()) {
    formRef.value.reportValidity();
    return;
  }

  submitting.value = true;
  try {
    const response = await fetch(apiUrl('/api/contact'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({
        name: form.name,
        email: form.email,
        topic: form.topic,
        message: form.message,
      }),
    });
    const payload = await response.json();
    if (!response.ok) {
      serverError.value = payload.error || 'Could not send your message. Please try again.';
      return;
    }

    submittedMessage.value = payload.message || 'Thank you! Your message has been sent.';
    form.name = '';
    form.email = '';
    form.topic = 'Collaboration';
    form.message = '';
    formRef.value?.reset();
    resetValidation();
  } catch {
    serverError.value = 'Network error. Please check that the API server is running.';
  } finally {
    submitting.value = false;
  }
}

watch(
  () => props.open,
  (isOpen) => {
    const dialog = dialogRef.value;
    if (!dialog) return;
    if (isOpen && !dialog.open) {
      submittedMessage.value = '';
      serverError.value = '';
      dialog.showModal();
    } else if (!isOpen && dialog.open) {
      dialog.close();
    }
  }
);

onMounted(() => {
  const dialog = dialogRef.value;
  if (!dialog) return;
  if (!('closedBy' in HTMLDialogElement.prototype)) {
    dialog.addEventListener('pointerdown', handlePointerDown);
    dialog.addEventListener('pointerup', handlePointerUp);
  }
});

onUnmounted(() => {
  const dialog = dialogRef.value;
  if (!dialog) return;
  dialog.removeEventListener('pointerdown', handlePointerDown);
  dialog.removeEventListener('pointerup', handlePointerUp);
});
</script>

<template>
  <dialog
    ref="dialogRef"
    closedby="any"
    aria-labelledby="contact-modal-title"
    class="w-[min(92vw,560px)] max-h-[90svh] m-auto p-0 rounded-xl bg-surface text-on-surface border border-outline-variant overflow-hidden"
    @close="handleClose"
  >
    <div class="max-h-[90svh] overflow-y-auto">
      <div class="sticky top-0 z-10 flex items-center justify-between gap-gutter-md px-gutter-md sm:px-gutter-lg md:px-gutter-xl py-gutter-md border-b border-outline-variant bg-surface-container-low/95 backdrop-blur">
        <span class="font-label text-label-sm sm:text-label-md uppercase text-accent-gold truncate">
          CONTACT · PORTFOLIO
        </span>
        <form method="dialog" class="shrink-0">
          <button
            type="submit"
            aria-label="Close contact form"
            class="w-10 h-10 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface hover:text-primary-deep transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
          >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </button>
        </form>
      </div>

      <div class="p-gutter-md sm:p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
          <h1 id="contact-modal-title" class="font-headline text-headline-lg-mobile text-on-surface">
            Send a <span class="italic font-medium text-primary-deep">note</span>
          </h1>
          <p class="font-body text-body-md text-on-surface-variant">
            Open for internships, cultural projects, and digital design collaborations — or write directly to
            <a :href="`mailto:${email}`" class="text-primary-deep underline underline-offset-2">{{ email }}</a>.
          </p>
        </div>

        <!-- Success state -->
        <div
          v-if="submittedMessage"
          role="status"
          class="rounded-md bg-secondary-container/70 border border-secondary px-gutter-md py-gutter-md flex flex-col gap-gutter-xs"
        >
          <p class="font-label text-label-lg text-on-surface">Message received</p>
          <p class="font-body text-body-md text-on-surface-variant">{{ submittedMessage }}</p>
        </div>

        <!-- Server error -->
        <div
          v-if="serverError"
          role="alert"
          class="rounded-md bg-primary-container/40 border border-primary-deep px-gutter-md py-gutter-sm font-body text-body-md text-primary-deep"
        >
          {{ serverError }}
        </div>

        <form ref="formRef" class="flex flex-col gap-gutter-md" @submit.prevent="handleSubmit">
          <div class="flex flex-col gap-gutter-xs">
            <label for="contact-name" class="font-label text-label-md uppercase text-on-surface">
              Your Name
            </label>
            <input
              id="contact-name"
              v-model="form.name"
              type="text"
              name="name"
              required
              minlength="2"
              autocomplete="name"
              autofocus
              placeholder="e.g. Somchai Prasert"
              data-error="contact-name-error"
              class="field-input w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-primary"
            />
            <div id="contact-name-error" class="field-error items-center gap-gutter-xs font-body text-sm text-primary-deep">
              <span role="img" aria-label="Error">!</span>
              <span>Please enter your name (at least 2 characters).</span>
            </div>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <label for="contact-email" class="font-label text-label-md uppercase text-on-surface">
              Email Address
            </label>
            <span id="contact-email-hint" class="font-body text-xs text-on-surface-variant">
              Format: you@example.com
            </span>
            <input
              id="contact-email"
              v-model="form.email"
              type="email"
              name="email"
              required
              autocomplete="email"
              placeholder="you@example.com"
              aria-describedby="contact-email-hint"
              data-error="contact-email-error"
              class="field-input w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-primary"
            />
            <div id="contact-email-error" class="field-error items-center gap-gutter-xs font-body text-sm text-primary-deep">
              <span role="img" aria-label="Error">!</span>
              <span>Enter an email address in the format you@example.com.</span>
            </div>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <label for="contact-topic" class="font-label text-label-md uppercase text-on-surface">
              Topic
            </label>
            <select
              id="contact-topic"
              v-model="form.topic"
              name="topic"
              class="w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
            >
              <option value="Collaboration">Creative Collaboration</option>
              <option value="Internship">Internship Opportunity</option>
              <option value="Exhibition">Exhibition &amp; Curation</option>
              <option value="General Inquiry">General Inquiry</option>
            </select>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <label for="contact-message" class="font-label text-label-md uppercase text-on-surface">
              Message
            </label>
            <span id="contact-message-hint" class="font-body text-xs text-on-surface-variant">
              At least 10 characters
            </span>
            <textarea
              id="contact-message"
              v-model="form.message"
              name="message"
              rows="4"
              required
              minlength="10"
              placeholder="Tell me about your project, timeline, or idea..."
              aria-describedby="contact-message-hint"
              data-error="contact-message-error"
              class="field-input w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-primary resize-y"
            />
            <div id="contact-message-error" class="field-error items-center gap-gutter-xs font-body text-sm text-primary-deep">
              <span role="img" aria-label="Error">!</span>
              <span>Please write a message of at least 10 characters.</span>
            </div>
          </div>

          <div class="pt-gutter-sm flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm sm:gap-gutter-md">
            <button
              type="button"
              class="w-full sm:w-auto rounded-full px-gutter-lg py-gutter-sm font-label text-label-lg text-on-surface-variant hover:text-primary-deep transition-colors duration-state-change"
              @click="dialogRef?.close()"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="submitting"
              class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm rounded-full bg-primary-deep text-on-primary-deep px-gutter-xl py-gutter-sm font-label text-label-lg transition-colors duration-state-change hover:bg-primary disabled:opacity-60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
              <span>{{ submitting ? 'Sending…' : 'Send Message' }}</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">east</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </dialog>
</template>
