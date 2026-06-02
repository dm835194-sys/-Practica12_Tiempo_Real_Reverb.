<script setup>
defineProps({
  label: String,
  name: String,
  modelValue: [String, Number], // Recibe el valor del v-model
  error: String                 // Recibe el texto del error
})
defineEmits(['update:modelValue'])
</script>

<template>
  <div style="margin-bottom: 15px;">
    <label :for="name" style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px;">
      {{ label }}
    </label>
    
    <input 
      :id="name"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      :style="{ width: '100%', padding: '8px', border: error ? '1px solid #dc3545' : '1px solid #ccc', borderRadius: '4px' }"
    />
    
    <span v-if="error" style="color: #dc3545; font-size: 12px; margin-top: 5px; display: block; font-weight: bold;">
      {{ error }}
    </span>
  </div>
</template>