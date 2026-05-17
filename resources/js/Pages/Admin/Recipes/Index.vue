<script setup>
import { faEdit, faTrash } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { Head, router } from "@inertiajs/vue3";
import { useAttrs } from "vue";
import debounce from "lodash/debounce";
import { ref, watch } from "vue";
import Button from "@/Components/Button.vue";
import Input from "@/Components/Input.vue";
import Pagination from "@/Components/Pagination.vue";
import DefaultLayout from "@/Layouts/Default.vue";
import { trans } from "laravel-vue-i18n";

const attrs = useAttrs();

let props = defineProps({
  recipes: Object,
  filters: Object,
});

let search = ref(props.filters.search);

watch(
  search,
  debounce((value) => {
    router.get(
      route(`admin.recipes.index.${attrs.locale}`),
      { search: value },
      {
        preserveState: true,
        replace: true,
      },
    );
  }, 300),
);

function confirmDeletion(recipe_id) {
  if (confirm(trans("recipes.admin_index.confirm_delete"))) {
    router.delete(route(`recipes.destroy.${attrs.locale}`, recipe_id), {
      method: "delete",
    });
  }
}
</script>

<template>
  <Head :title="$t('recipes.admin_index.title')" />

  <DefaultLayout>
    <template #header>{{ $t("recipes.admin_index.title") }}</template>

    <div class="mb-4 flex items-center justify-end px-2 sm:px-0">
      <Input v-model="search" :placeholder="$t('recipes.admin_index.search')" class="w-full p-2 sm:w-60" />
    </div>

    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
      <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
        <div class="overflow-hidden border-b border-gray-200 bg-white shadow sm:rounded-md">
          <table v-if="recipes.data.length > 0" class="min-w-full divide-y divide-gray-200">
            <tr v-for="recipe in recipes.data" :key="recipe.id">
              <td class="whitespace-nowrap px-4 py-5 leading-tight sm:px-6">
                {{ recipe.title }}<br />
                <span class="text-sm text-gray-500">{{ recipe.author.name }} ({{ recipe.author.email }})</span>
              </td>

              <td class="space-x-2 whitespace-nowrap px-4 py-5 text-right text-sm font-medium sm:px-6">
                <Button
                  :href="route(`recipes.edit.${attrs.locale}`, recipe.id)"
                  class="text-indigo-600 no-underline hover:text-indigo-900 hover:underline"
                  :aria-label="$t('recipes.admin_index.edit')"
                >
                  <FontAwesomeIcon :icon="faEdit" />
                </Button>
 
                <Button
                  button-style="danger"
                  :aria-label="$t('recipes.admin_index.delete')"
                  @click="confirmDeletion(recipe.id)"
                >
                  <FontAwesomeIcon :icon="faTrash" />
                </Button>
              </td>
            </tr>
          </table>

          <p v-else class="px-4 py-5 sm:px-6">
            {{ $t("recipes.admin_index.no_recipes_found", { search: filters.search }) }}
          </p>
        </div>
      </div>
    </div>

    <div class="mt-6 px-4 py-5 sm:px-6">
      <Pagination :links="recipes.links" class="flex flex-auto flex-wrap justify-center" />
    </div>
  </DefaultLayout>
</template>
