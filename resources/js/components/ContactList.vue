<template>
  <div>
    <h1>Contact List</h1>

    <ul>
      <li v-for="contact in contacts" :key="contact.id">
        {{ contact.name }} ({{ contact.email }})
      </li>
    </ul>

    <p v-if="error" style="color: red;">Error receiving contact: {{ error }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const contacts = ref([]);
const error = ref(null);

const loadContacts = async () => {
  try {
    const response = await fetch('/api/contacts');
    if (!response.ok) throw new Error('Server error');
    contacts.value = await response.json();
  } catch (err) {
    error.value = err.message;
  }
};

onMounted(loadContacts);
</script>
