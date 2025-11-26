<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3';

const dialog = ref(false)

const props = defineProps({
  user: Object,
});

function handleModalClose() {

    // 2. Llama al endpoint de Laravel (ejemplo: una petición POST)
    router.post(route('category.create'), {
        user_id: props.user.id,
        status: 'modal_closed',
    }, {
        // Opciones de Inertia
        preserveScroll: true, // Mantiene la posición del scroll
        // Si no quieres que recargue la página, usa:
        // preserveState: true,
        
        onSuccess: () => {
            console.log('Acción de cierre de modal registrada con éxito en el servidor.');
        },
        onError: () => {
            console.error('Hubo un error al registrar la acción.');
        },
        onFinish: () => {
            dialog.value = false
        }
    });
}

</script>

<template>
  <v-container class="bg-surface-variant h-screen w-100">
    <v-btn variant="outlined" @click="dialog = true">
    Button
    </v-btn>
  </v-container>

    <v-dialog
      v-model="dialog"
      width="auto"
    >
      <v-card
        max-width="400"
        prepend-icon="mdi-update"
        text="Your application will relaunch automatically after the update is complete."
        title="Update in progress"
      >
        <template v-slot:actions>
          <v-btn
            class="ms-auto"
            text="Ok"
            @click="handleModalClose"
          ></v-btn>
        </template>
      </v-card>
    </v-dialog>
</template>
