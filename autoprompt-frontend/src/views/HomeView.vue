<script setup lang ="ts">
import { onMounted } from 'vue';
import { useAuthStore } from '@/stores/auth';
import api from '@/services/api'

const auth = useAuthStore()

onMounted(async ()=> {
  await auth.login('team888@test.com', '12345678')
})

onMounted(async () => {
  const response = await api.get('/prompts')
  console.log(response.data)
})
</script>


