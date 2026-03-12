/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./resources/**/*.blade.php", "./resources/**/*.js", "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php"],
  theme: {
    extend: {},
  },
  plugins: [],
}

//Los asteriscos significan que cualquier archivo nuevo que se agregue, obtendrá lo mismo.
