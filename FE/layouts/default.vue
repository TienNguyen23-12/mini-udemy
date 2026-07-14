<template>
  <div>
    <WebHeader />

    <main>
      <slot />
    </main>
  </div>
</template>

<script>
export default {
  name: "DefaultLayout",
};
</script>
