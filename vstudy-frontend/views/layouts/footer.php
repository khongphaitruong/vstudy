</main> </div> </div> <footer class="text-center mt-5 p-3 text-muted" style="background-color: #f1f1f1;">
        <p>&copy; 2025 VStudy</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Thêm JS để xác nhận xóa
        function confirmDelete(event) {
            if (!confirm('Bạn có chắc chắn muốn xóa kỳ học này?')) {
                event.preventDefault();
            }
        }
    </script>
</body>
</html>