<template>
  <table class="min-w-full border border-gray-300">
    <thead>
      <tr class="bg-gray-100">
        <th
          v-for="col in columns"
          :key="col.key"
          class="text-left px-3 py-2 border-b border-gray-300"
        >
          {{ col.label }}
        </th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="(row, index) in data" :key="index" class="hover:bg-gray-50">
        <td
          v-for="col in columns"
          :key="col.key"
          class="px-3 py-2 border-b border-gray-200"
        >
          <slot :name="col.key" :row="row">
            {{ row[col.key] }}
          </slot>
        </td>
      </tr>
    </tbody>
  </table>
</template>

<script setup>
const props = defineProps({
  columns: {
    type: Array,
    required: true,
  },
  data: {
    type: Array,
    required: true,
  },
});
</script>
