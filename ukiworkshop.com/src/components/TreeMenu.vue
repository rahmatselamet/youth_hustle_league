<template>
  <ul class="tree_menu no-padding-left">
    <template v-for="(item, idx) in items">
      <li :key="item.id">
        <label class="radio-inline no-padding-left">
          {{ item.name }}
          <template v-if="!item.children || !item.children.length">
            - <a href="javascript:void(0);" class="fs-10px" @click="$emit('select-all', item)">Select All</a>
          </template>
        </label>
        <ul class="d-flex mt-2" v-if="!item.children || !item.children.length">
          <template v-for="(v_a, k_a) in item.actions">
            <li class="p-0 mr-2" :key="k_a">
              <label class="radio-inline no-padding-left">
                <input type="checkbox"
                  v-model="v_a.is_select"
                  :true-value="1"
                  :false-value="0">
                {{ v_a.name }}
              </label>
            </li>
          </template>
        </ul>
        <!-- Recursive call for children -->
        <TreeMenu
          v-if="item.children && item.children.length"
          :items="item.children"
          @select-all="$emit('select-all', $event)"
        />
      </li>
    </template>
  </ul>
</template>

<script>
export default {
  name: 'TreeMenu',
  props: {
    items: Array
  }
}
</script>