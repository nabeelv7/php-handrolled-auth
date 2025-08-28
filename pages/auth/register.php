<main style="display: flex; flex-direction: column; gap: 10px; justify-content: center; align-items: center; min-height: 100vh; max-width: 500px; margin-inline: auto;">
    <h1>Create Account</h1>
    <form action="/api/register.post" method="POST" style="width: 100%;">
        <label for="username">Username</label>
        <input required type="text" name="username" aria-label="username">

        <label for="email">Email</label>
        <input required type="email" name="email" aria-label="email">

        <label for="password">Password</label>

        <div x-data="{ show: false }" style="position: relative; width: 100%;">

            <input required style="padding-right: 2em;" :type="show ? 'text' : 'password'" name="password" aria-label="password">

            <button type="button" :aria-label="show ? 'Hide password' : 'Show password'" style="all: unset; position: absolute; top: 40%; right: 16px; cursor: pointer; line-height: 0; transform: translateY(-50%);" @click="show = !show">
                <div x-show="!show">
                    <? include __DIR__ . "/../../components/closed-eye.php"; ?>
                </div>

                <div x-show="show">
                    <? include __DIR__ . "/../../components/open-eye.php"; ?>
                </div>
            </button>

        </div>

        <button type="submit">Create Account</button>
    </form>
</main>