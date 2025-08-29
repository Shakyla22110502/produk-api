<template>
  <div class="input-field">
    <label :for="id">{{ label }}</label>

    <!-- Text / Number -->
    <input
      v-if="type === 'text' || type === 'number'"
      :id="id"
      :type="type"
      :placeholder="placeholder"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
    />

    <!-- File -->
    <input
      v-else-if="type === 'file'"
      :id="id"
      type="file"
      @change="$emit('update:modelValue', $event.target.files[0])"
    />

    <!-- Select -->
    <select
      v-else-if="type === 'select'"
      :id="id"
      :value="modelValue"
      @change="$emit('update:modelValue', $event.target.value)"
    >
      <option v-for="option in options" :key="option.value" :value="option.value">
        {{ option.label }}
      </option>
    </select>

    <!-- Default Fallback -->
    <input
      v-else
      :id="id"
      type="text"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
    />

    <!-- Error -->
    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>

<script>
export default {
  name: "InputField",
  props: {
    id: String,
    label: String,
    type: {
      type: String,
      default: "text",
    },
    placeholder: String,
    modelValue: [String, Number, File],
    options: {
      type: Array,
      default: () => [],
    },
    error: String,
  },
};
</script>

<style scoped>
.input-field {
  display: flex;
  flex-direction: column;
  margin-bottom: 15px;
}
.error {
  color: red;
  font-size: 0.85em;
}
</style>
