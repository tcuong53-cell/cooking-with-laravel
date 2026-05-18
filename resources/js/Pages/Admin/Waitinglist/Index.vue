<script setup>
import { faCheck, faTimes, faEgg } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { Head, router } from "@inertiajs/vue3";
import { useAttrs, ref, watch } from "vue";
import debounce from "lodash/debounce";
import Button from "@/Components/Button.vue";
import Input from "@/Components/Input.vue";
import Pagination from "@/Components/Pagination.vue";
import DefaultLayout from "@/Layouts/Default.vue";
import { trans } from "laravel-vue-i18n";

const attrs = useAttrs();

const props = defineProps({
  users: Object,
  filters: Object,
});

const search = ref(props.filters.search);
const showDenyModal = ref(false);
const selectedUser = ref(null);
const denyReason = ref("");

watch(
  search,
  debounce((value) => {
    router.get(
      route(`admin.waitinglist.index.${attrs.locale}`),
      { search: value },
      {
        preserveState: true,
        replace: true,
      },
    );
  }, 300),
);

function confirmAccept(user) {
  if (confirm(trans("users.waitinglist.index.confirm_accept"))) {
    router.post(route(`admin.waitinglist.accept.${attrs.locale}`, user.id));
  }
}

function openDenyModal(user) {
  selectedUser.value = user;
  denyReason.value = "";
  showDenyModal.value = true;
}

function closeDenyModal() {
  showDenyModal.value = false;
  selectedUser.value = null;
  denyReason.value = "";
}

function submitDeny() {
  if (!denyReason.value.trim()) {
    return;
  }
  router.post(route(`admin.waitinglist.deny.${attrs.locale}`, selectedUser.value.id), {
    reason: denyReason.value,
  });
  closeDenyModal();
}
</script>

<template>
  <Head :title="$t('users.waitinglist.index.title')" />

  <DefaultLayout>
    <template #header>{{ $t("users.waitinglist.index.title") }}</template>

    <div class="mb-4 flex items-center justify-end px-2 sm:px-0">
      <Input v-model="search" :placeholder="$t('users.waitinglist.index.search')" class="w-full p-2 sm:w-60" />
    </div>

    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
      <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
        <div class="overflow-hidden border-b border-gray-200 bg-white shadow sm:rounded-md">
          <table v-if="users.data.length > 0" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                  {{ $t("users.waitinglist.index.name") }}
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                  {{ $t("users.waitinglist.index.signup_date") }}
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                  {{ $t("users.waitinglist.index.early_bird") }}
                </th>
                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                  {{ $t("users.waitinglist.index.actions") }}
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
              <tr v-for="user in users.data" :key="user.id">
                <td class="whitespace-nowrap px-4 py-5 leading-tight sm:px-6">
                  {{ user.name }}<br />
                  <span class="text-sm text-gray-500">{{ user.email }}</span>
                </td>

                <td class="whitespace-nowrap px-4 py-5 text-sm text-gray-500 sm:px-6">
                  {{ user.created_at }}
                </td>

                <td class="whitespace-nowrap px-4 py-5 text-sm sm:px-6">
                  <span
                    v-if="user.is_early_bird"
                    class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800"
                  >
                    <FontAwesomeIcon :icon="faEgg" class="h-3 w-3" />
                    {{ $t("users.waitinglist.index.early_bird_badge") }}
                  </span>
                </td>

                <td class="space-x-2 whitespace-nowrap px-4 py-5 text-right text-sm font-medium sm:px-6">
                  <Button
                    button-style="success"
                    :aria-label="$t('users.waitinglist.index.accept')"
                    @click="confirmAccept(user)"
                  >
                    <FontAwesomeIcon :icon="faCheck" />
                  </Button>

                  <Button
                    button-style="danger"
                    :aria-label="$t('users.waitinglist.index.deny')"
                    @click="openDenyModal(user)"
                  >
                    <FontAwesomeIcon :icon="faTimes" />
                  </Button>
                </td>
              </tr>
            </tbody>
          </table>

          <p v-else class="px-4 py-5 sm:px-6">
            {{ $t("users.waitinglist.index.no_users_found") }}
          </p>
        </div>
      </div>
    </div>

    <div class="mt-6 px-4 py-5 sm:px-6">
      <Pagination :links="users.links" class="flex flex-auto flex-wrap justify-center" />
    </div>

    <!-- Deny Modal -->
    <div
      v-if="showDenyModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
      @click.self="closeDenyModal"
    >
      <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
        <h3 class="mb-4 text-lg font-semibold text-gray-900">
          {{ $t("users.waitinglist.index.deny_title", { name: selectedUser?.name }) }}
        </h3>

        <p class="mb-4 text-sm text-gray-600">
          {{ $t("users.waitinglist.index.deny_description") }}
        </p>

        <textarea
          v-model="denyReason"
          :placeholder="$t('users.waitinglist.index.deny_reason_placeholder')"
          class="mb-4 w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-[#eb4a36] focus:ring-2 focus:ring-[#eb4a36]"
          rows="4"
          required
        ></textarea>

        <div class="flex justify-end gap-3">
          <Button
            @click="closeDenyModal"
            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 no-underline hover:bg-gray-50"
          >
            {{ $t("users.waitinglist.index.cancel") }}
          </Button>

          <Button
            button-style="danger"
            :disabled="!denyReason.trim()"
            @click="submitDeny"
            class="rounded-lg px-4 py-2 text-sm font-medium no-underline disabled:opacity-50"
          >
            {{ $t("users.waitinglist.index.deny") }}
          </Button>
        </div>
      </div>
    </div>
  </DefaultLayout>
</template>
