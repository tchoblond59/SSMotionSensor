<script setup lang="ts">
import { Activity } from '@lucide/vue'
import { useDevice } from '@larahome/sdk'
const item = useDevice()
</script>
<template>
  <div class="my-auto py-3">
      <Activity class="mb-2" aria-hidden="true"/>
      <strong class="text-2xl">{{ item.value == null ? 'Inconnue' : item.value === 1 ? 'Détectée' : 'Aucune' }}</strong>
    <p class="text-sm">{{ item.description }}</p>
  </div>
</template>
