import { useApi } from './useApi';
import { ref } from 'vue';

export function useVowelApi() {
  const { get } = useApi();
  const loading = ref(false);
  const error = ref(null);

  /**
   * Fetch all vowels
   */
  const fetchVowels = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await get('/api/vowels');
      return response;
    } catch (err) {
      error.value = err.message || 'Error fetching vowels';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  /**
   * Fetch vowel by ID
   */
  const fetchVowelById = async (vowelId) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await get(`/api/vowels/${vowelId}`);
      return response;
    } catch (err) {
      error.value = err.message || 'Error fetching vowel';
      throw err;
    } finally {
      loading.value = false;
    }
  };

  return {
    loading,
    error,
    fetchVowels,
    fetchVowelById,
  };
}

