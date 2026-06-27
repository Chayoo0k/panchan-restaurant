// Функция для ограничения значений (замена нештатного clamp)
const clamp = (num, min, max) => Math.min(Math.max(num, min), max);

// 1. Исправление логики кнопок увеличения (+) и уменьшения (-) количества
document.querySelectorAll('.bt_plus').forEach(button => {
    button.onclick = (event) => {
        const input = event.currentTarget.parentNode.querySelector('.quantity');
        input.value = clamp(Number(input.value) + 1, 1, 20);
    };
});

document.querySelectorAll('.bt_minus').forEach(button => {
    button.onclick = (event) => {
        const input = event.currentTarget.parentNode.querySelector('.quantity');
        input.value = clamp(Number(input.value) - 1, 1, 20);
    };
});

// 2. Исправление уязвимости при ручном вводе значений в саму форму
document.querySelectorAll('input[type="number"]').forEach(input => {
    const min = Number(input.min) || 1;
    const max = Number(input.max) || 20;

    input.addEventListener('input', (e) => {
        let value = Number(input.value);
        
        if (value > max) input.value = max;
        if (value < min) input.value = min;
    });
});