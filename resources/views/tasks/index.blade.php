<x-app-layout>
    <h1>Мои задачи</h1>

    <form method="POST" action="/tasks">
        @csrf
        <input name="title" placeholder="Новая задача">
        <button>Добавить</button>
    </form>

    <ul>
        @foreach($tasks as $task)
            <li>
                {{ $task->title }}
                <form method="POST" action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('DELETE')
                    <button>Удалить</button>
                </form>
            </li>
        @endforeach
    </ul>
</x-app-layout>
