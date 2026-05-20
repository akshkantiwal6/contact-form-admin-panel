  <script>
    // Common JavaScript functions can be added here
    function togglePassword(inputId) {
      const input = document.getElementById(inputId);
      input.type = input.type === "password" ? "text" : "password";
    }

    function confirmAction(message) {
      return confirm(message || 'Are you sure you want to perform this action?');
    }
  </script>
</body>
</html>