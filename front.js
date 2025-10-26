function create_Account(){
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (username && password) {
      // Check if the username already exists
      const userExists = users.some(user => user.username === username);

      if (userExists) {
        alert("Username already exists. Please choose a different one.");
      } else {
       
        users.push({ username: username, password: password });
        alert("Account created successfully!\nUsername: " + username);

    
        document.getElementById("username").value = "";
        document.getElementById("password").value = "";

        console.log("All Users:", users); 
      }
    } else {
      alert("Please fill out both fields.");
    }

}