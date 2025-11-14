// Esperar a que todo el HTML esté cargado
document.addEventListener('DOMContentLoaded', () => {

    // --- 1. OBTENER ELEMENTOS DEL DOM ---
    const loadingScreen = document.getElementById('loading-screen');
    const resultsScreen = document.getElementById('results-screen');
    const progressBar = document.getElementById('progress-bar-inner');
    const progressText = document.getElementById('progress-text');
    const questionText = document.getElementById('question-text');
    const answerInput = document.getElementById('answer-input');
    const btnCheck = document.getElementById('btn-check-answer');
    const btnNext = document.getElementById('btn-next-question');
    const statLives = document.getElementById('stat-lives');
    const statScore = document.getElementById('stat-score');
    const statStreak = document.getElementById('stat-streak');
    
    // --- 2. INICIALIZAR VARIABLES DEL JUEGO ---
    let allExercises = GAME_DATA.ejercicios;
    const gameRules = GAME_DATA.reglas;

    // Filtrar preguntas por la dificultad elegida
    let gameQuestions = allExercises.filter(ej => 
        ej.dificultad === gameRules.dificultad
    );
    
    // Si no hay preguntas de esa dificultad, usar las de 'facil'
    if (gameQuestions.length === 0) {
        console.warn(`No se encontraron preguntas de dificultad '${gameRules.dificultad}'. Usando 'facil'.`);
        gameQuestions = allExercises.filter(ej => ej.dificultad === 'facil');
    }
    
    // Limitar al número total de preguntas según las reglas
    gameQuestions = gameQuestions.slice(0, gameRules.total_preguntas);
    
    const totalGameQuestions = gameQuestions.length;
    
    let currentQuestionIndex = 0;
    let correctAnswers = 0;
    let lives = 4;
    let score = 0;
    let streak = 0;

    // --- 3. FUNCIONES DEL JUEGO ---

    /**
     * Carga la pregunta actual en la UI
     */
    function loadQuestion() {
        if (currentQuestionIndex >= totalGameQuestions || lives <= 0) {
            endGame();
            return;
        }

        const question = gameQuestions[currentQuestionIndex];
        questionText.innerText = question.problema;

        // Actualizar UI
        answerInput.value = '';
        answerInput.disabled = false;
        answerInput.className = '';
        btnCheck.style.display = 'block';
        btnNext.style.display = 'none';

        const progressPercent = ((currentQuestionIndex) / totalGameQuestions) * 100;
        progressBar.style.width = `${progressPercent}%`;
        progressText.innerText = `Pregunta ${currentQuestionIndex + 1} / ${totalGameQuestions}`;
    }

    /**
     * Valida la respuesta del usuario (versión JS de la de PHP)
     */
    function validateAnswer(userAnswer, correctAnswer) {
        userAnswer = String(userAnswer).trim().toLowerCase();
        correctAnswer = String(correctAnswer).trim().toLowerCase();

        if (userAnswer === correctAnswer) {
            return true;
        }
        
        if (!isNaN(userAnswer) && !isNaN(correctAnswer)) {
            const diff = Math.abs(parseFloat(userAnswer) - parseFloat(correctAnswer));
            return diff <= 0.01; // Tolerancia para decimales
        }
        
        return false;
    }

    /**
     * Comprueba la respuesta introducida
     */
    function checkAnswer() {
        const userAnswer = answerInput.value;
        if (userAnswer === '') return;

        const question = gameQuestions[currentQuestionIndex];
        const isCorrect = validateAnswer(userAnswer, question.respuesta_correcta);

        answerInput.disabled = true;
        btnCheck.style.display = 'none';
        btnNext.style.display = 'block';

        if (isCorrect) {
            // Correcto
            answerInput.classList.add('correct');
            correctAnswers++;
            streak++;
            score += (question.puntos || 10) + streak; // Sumar puntos + racha
            statScore.innerText = `🏆 ${score}`;
            statStreak.innerText = `🔥 ${streak}`;
        } else {
            // Incorrecto
            answerInput.classList.add('incorrect');
            lives--;
            streak = 0;
            statLives.innerText = `❤️ ${lives}`;
            statStreak.innerText = `🔥 ${streak}`;
        }
    }

    /**
     * Pasa a la siguiente pregunta
     */
    function nextQuestion() {
        currentQuestionIndex++;
        loadQuestion();
    }

    /**
     * Termina el juego y muestra los resultados
     */
    function endGame() {
        progressBar.style.width = `100%`;
        progressText.innerText = `Completado`;

        // Calcular si desbloqueó
        const unlocked = correctAnswers >= gameRules.correctas_para_desbloquear;

        // Mostrar pantalla de resultados
        document.getElementById('results-score').innerText = `${correctAnswers}/${totalGameQuestions}`;
        
        if (unlocked) {
            document.getElementById('results-title').innerText = '¡Reino Completado!';
            document.getElementById('results-unlock').innerText = '🔓 ¡Has desbloqueado el siguiente reino!';
            document.getElementById('results-score').style.borderColor = '#43e97b';
        } else {
            document.getElementById('results-title').innerText = '¡Reino Fallido!';
            document.getElementById('results-unlock').innerText = '❌ No alcanzaste las respuestas necesarias. ¡Inténtalo de nuevo!';
            document.getElementById('results-score').style.borderColor = '#ff0080';
        }
        
        resultsScreen.classList.add('active');

        // Guardar el progreso en el servidor
        saveProgress(unlocked, score, correctAnswers);
    }

    /**
     * Envía los datos al servidor para guardar el progreso
     */
    async function saveProgress(unlocked, finalScore, correctCount) {
        try {
            const data = {
                usuario_id: gameRules.usuario_id,
                reino_id: gameRules.reino_id,
                dificultad: gameRules.dificultad,
                desbloqueado: unlocked,
                puntos: finalScore,
                correctas: correctCount,
                total: totalGameQuestions
            };

            const response = await fetch('../app/controllers/guardar_progreso.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            if (result.success) {
                console.log('Progreso guardado exitosamente.');
            } else {
                console.error('Error al guardar el progreso:', result.message);
            }
        } catch (error) {
            console.error('Error fatal al guardar:', error);
        }
    }

    // --- 4. INICIAR EL JUEGO ---
    
    // Si no hay preguntas, mostrar error y terminar
    if (totalGameQuestions === 0) {
        questionText.innerText = "¡Oh no! Parece que no hay preguntas para este reino y dificultad todavía.";
        answerArea.style.display = 'none';
        btnCheck.style.display = 'none';
        btnNext.style.display = 'none';
        loadingScreen.classList.remove('active');
        return;
    }
    
    // Iniciar el juego
    setTimeout(() => {
        loadingScreen.classList.remove('active');
        loadQuestion();
    }, 1000); // Simular tiempo de carga

    // Conectar botones a funciones
    btnCheck.addEventListener('click', checkAnswer);
    btnNext.addEventListener('click', nextQuestion);
    // Permitir presionar "Enter" para verificar
    answerInput.addEventListener('keyup', (e) => {
        if (e.key === 'Enter') {
            if (btnCheck.style.display === 'block') {
                checkAnswer();
            } else {
                nextQuestion();
            }
        }
    });

});