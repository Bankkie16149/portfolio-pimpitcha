<script setup>
import { ref, watch, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  project: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['close']);
const dialogRef = ref(null);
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
  emit('close');
};

watch(
  () => props.project,
  (nextProject) => {
    const dialog = dialogRef.value;
    if (!dialog) return;
    if (nextProject && !dialog.open) {
      dialog.showModal();
    } else if (!nextProject && dialog.open) {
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
    aria-labelledby="project-modal-title"
    class="w-[min(92vw,760px)] max-h-[88svh] m-auto p-0 rounded-xl bg-surface text-on-surface border border-outline-variant overflow-hidden"
    @close="handleClose"
  >
    <div v-if="project" class="max-h-[88svh] overflow-y-auto">
      <div class="sticky top-0 z-10 flex items-center justify-between gap-gutter-md px-gutter-md sm:px-gutter-lg md:px-gutter-xl py-gutter-md bg-surface/95 backdrop-blur border-b border-outline-variant">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <span class="font-label text-label-md text-accent-gold tabular-nums shrink-0">{{ project.index }}</span>
          <span class="w-4 h-px bg-outline-variant shrink-0" aria-hidden="true" />
          <span class="font-label text-label-sm sm:text-label-md uppercase text-on-surface-variant tabular-nums truncate">
            {{ project.category }} · {{ project.year }}
          </span>
        </div>

        <form method="dialog" class="shrink-0">
          <button
            type="submit"
            autofocus
            aria-label="Close project details"
            class="w-10 h-10 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-primary-deep transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
          >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </button>
        </form>
      </div>

      <div class="p-gutter-md sm:p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="aspect-[16/10] w-full rounded-lg overflow-hidden bg-surface-container-low">
          <img
            :src="project.imageUrl"
            :alt="project.imageAlt"
            class="w-full h-full object-cover"
          />
        </div>

        <div class="flex flex-col gap-gutter-sm md:gap-gutter-md">
          <h1 id="project-modal-title" class="font-headline text-title-lg md:text-headline-md text-on-surface break-words">
            {{ project.title }}
          </h1>
          <p class="font-body text-body-md md:text-body-lg text-on-surface-variant text-pretty">
            {{ project.overview }}
          </p>
        </div>

        <div class="pt-gutter-md border-t border-outline-variant grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase text-accent-gold">Role</span>
            <span class="font-body text-body-md text-on-surface">{{ project.role }}</span>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase text-accent-gold">Tools &amp; Craft</span>
            <div class="flex flex-wrap gap-gutter-sm pt-gutter-xs">
              <span
                v-for="tool in project.tools"
                :key="tool"
                class="inline-flex items-center rounded-full bg-secondary-container text-on-secondary-container px-gutter-md py-gutter-xs font-label text-label-md"
              >
                {{ tool }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </dialog>
</template>
