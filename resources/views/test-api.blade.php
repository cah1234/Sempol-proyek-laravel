<!DOCTYPE html>
<html>
<head>
    <title>Test API</title>
</head>
<body>
    <h1>Test API Menu</h1>
    <div id="result">Loading...</div>
    
    <script>
        fetch('/api/menu')
            .then(response => response.text())
            .then(data => {
                document.getElementById('result').innerHTML = `
                    <pre>${data}</pre>
                `;
            })
            .catch(error => {
                document.getElementById('result').innerHTML = `Error: ${error}`;
            });
    </script>
</body>
</html>