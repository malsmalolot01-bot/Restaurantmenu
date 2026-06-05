<!DOCTYPE html>
<html>
<head>
    <title>Menu Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <h1>Menu Management System</h1>
    
    @if ($message = Session::get('success'))
        <div style="border: 1px solid green; padding: 10px; background-color: #e8f5e9; margin-bottom: 20px;">
            <p style="color: green;">{{ $message }}</p>
        </div>
    @endif

    <div style="margin-bottom: 20px;">
        <a href="{{ route('menus.create') }}" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
            <i class="fas fa-plus"></i> Add New Menu
        </a>
    </div>

    @if (count($menus) > 0)
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>ID</th>
                    <th>Menu Code</th>
                    <th>Food Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $menu)
                    <tr>
                        <td>{{ $menu->id }}</td>
                        <td>{{ $menu->menu_code }}</td>
                        <td>{{ $menu->food_name }}</td>
                        <td>{{ $menu->category }}</td>
                        <td>${{ $menu->price }}</td>
                        <td>
                            @if ($menu->food_image)
                                <img src="{{ asset('uploads/menu_images/' . $menu->food_image) }}" alt="Menu Image" style="width: 50px; height: 50px;">
                            @else
                                <span>No Image</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('menus.edit', $menu->id) }}">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('menus.destroy', $menu->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No menu records found. <a href="{{ route('menus.create') }}">Create one now</a></p>
    @endif
</body>
</html>
