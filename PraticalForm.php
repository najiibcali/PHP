<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailwind Practice</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-100">

    <div class=" bg-white mx-auto max-w-md rounded-lg mt-10 shadow-lg">
        <h1 class="text-center text-2xl pt-2">Student Registration</h1>

        <form Class="p-4 flex flex-col gap-2" >
            <label >Full Name</label>
            <input type="text" placeholder="Enter your name"
            class="box-border w-full p-3 border border-gray-300
            rounded-lg  focus:border-blue-500 focus:outline-none">

            <label >Email</label>
            <input type="email" placeholder="Enter your email"
            class="box-border w-full p-3 border border-gray-300 rounded-lg  focus:border-blue-500 focus:outline-none">

            <button class="self-center bg-green-500 text-xl rounded w-34 text-white
             mt-2 hover:bg-green-300" type="submit">Register</button>
        </form>
    </div>
</body>
</html>