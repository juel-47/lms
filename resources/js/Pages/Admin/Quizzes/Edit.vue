<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    quiz: Object,
    courses: Array,
    lessons: Array,
});

const form = useForm({
    title: props.quiz?.title || '',
    description: props.quiz?.description || '',
    course_id: props.quiz?.course_id || '',
    lesson_id: props.quiz?.lesson_id || '',
    pass_score: props.quiz?.pass_score || 70,
    time_limit: props.quiz?.time_limit || null,
    is_published: props.quiz?.is_published || false,
    questions: props.quiz?.questions || [],
});

const newQuestion = ref({
    question: '',
    options: ['', '', '', ''],
    correct_answer: 0,
});

const addQuestion = () => {
    if (!newQuestion.value.question.trim()) return;
    
    form.questions.push({
        id: Date.now(),
        question: newQuestion.value.question,
        options: [...newQuestion.value.options],
        correct_answer: newQuestion.value.correct_answer,
    });
    
    newQuestion.value = {
        question: '',
        options: ['', '', '', ''],
        correct_answer: 0,
    };
};

const removeQuestion = (index) => {
    form.questions.splice(index, 1);
};

const updateCorrectAnswer = (index) => {
    newQuestion.value.correct_answer = index;
};

const submit = () => {
    form.put(route('admin.quizzes.update', props.quiz?.id), {
        onSuccess: () => {
            // Success
        },
    });
};

const getCorrectOptionLabel = (index) => {
    const letters = ['A', 'B', 'C', 'D'];
    return letters[index];
};
</script>

<template>
    <AdminLayout>
        <Head title="Edit Quiz" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Edit Quiz</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Update quiz settings and map your questions</div>
        </template>
        <template #actions>
            <Link 
                :href="route('admin.quizzes.index')" 
                class="flex items-center gap-2 px-4 py-2 bg-white/5 hover:bg-white/10 text-slate-300 rounded-lg text-[13px] font-semibold transition-colors"
            >
                ← Back to Quizzes
            </Link>
        </template>

        <form @submit.prevent="submit" class="max-w-5xl mx-auto space-y-6">
            <!-- Header Actions -->
            <div class="flex items-center justify-end mb-6">
                <div class="flex gap-3">
                    <button 
                        type="button"
                        v-if="!form.is_published"
                        @click="form.is_published = true; submit()"
                        class="px-4 py-2 bg-emerald-600/20 text-emerald-500 hover:bg-emerald-600 hover:text-white border border-emerald-500/20 font-bold tracking-wide rounded-lg text-[12px] uppercase transition-colors"
                    >
                        Publish Quiz
                    </button>
                    <button 
                        type="button"
                        v-else
                        @click="form.is_published = false; submit()"
                        class="px-4 py-2 bg-amber-600/20 text-amber-500 hover:bg-amber-600 hover:text-white border border-amber-500/20 font-bold tracking-wide rounded-lg text-[12px] uppercase transition-colors"
                    >
                        Unpublish Quiz
                    </button>
                    <button 
                        type="submit"
                        :disabled="form.processing"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 focus:ring-4 focus:ring-blue-500/20 text-white font-semibold rounded-xl text-[13px] transition-all shadow-lg shadow-blue-500/20 disabled:opacity-50 flex items-center gap-2"
                    >
                         <svg v-if="form.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>{{ form.processing ? 'Saving...' : 'Save Changes' }}</span>
                    </button>
                </div>
            </div>

            <!-- Quiz Details -->
            <div class="bg-[#161d2e] rounded-2xl p-6 md:p-8 border border-white/5 space-y-6 shadow-sm">
                <h3 class="text-[14px] font-bold text-white mb-2 pb-4 border-b border-white/5 flex items-center gap-2">
                    <span class="text-xl">📝</span> Quiz Settings
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Quiz Title <span class="text-rose-500">*</span></label>
                        <input 
                            type="text" 
                            v-model="form.title" 
                            required
                            class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                            placeholder="Enter quiz title"
                        >
                        <p v-if="form.errors.title" class="mt-2 text-[12px] text-rose-500">{{ form.errors.title }}</p>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Description</label>
                        <textarea 
                            v-model="form.description" 
                            rows="3"
                            class="w-full px-4 py-3 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600 resize-y"
                            placeholder="Enter quiz description"
                        ></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Course <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select 
                                v-model="form.course_id" 
                                required
                                class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                            >
                                <option value="">Select Course</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.title }}
                                </option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Lesson (Optional)</label>
                        <div class="relative">
                            <select 
                                v-model="form.lesson_id"
                                class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                            >
                                <option value="">Select Lesson</option>
                                <option v-for="lesson in lessons" :key="lesson.id" :value="lesson.id">
                                    {{ lesson.title }}
                                </option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Pass Score (%) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input 
                                type="number" 
                                v-model="form.pass_score" 
                                min="0" 
                                max="100"
                                required
                                class="w-full pr-10 pl-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 font-mono text-[14px] font-bold focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors"
                            >
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <span class="text-slate-500 font-medium">%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Time Limit</label>
                        <div class="relative">
                            <input 
                                type="number" 
                                v-model="form.time_limit" 
                                min="1"
                                placeholder="No limit"
                                class="w-full pr-20 pl-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 font-mono text-[14px] font-bold focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                            >
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <span class="text-slate-500 font-medium text-[11px] uppercase tracking-wide">Mins</span>
                            </div>
                        </div>
                        <p class="text-slate-500 text-[11px] mt-2">Leave empty for infinite time.</p>
                    </div>
                </div>
            </div>

            <!-- Questions Editor -->
            <div class="bg-[#161d2e] rounded-2xl p-6 md:p-8 border border-white/5 space-y-6 shadow-sm">
                <div class="flex items-center justify-between mb-2 pb-4 border-b border-white/5">
                    <h3 class="text-[14px] font-bold text-white flex items-center gap-2">
                        <span class="text-xl">✅</span> Question Bank ({{ form.questions.length }})
                    </h3>
                </div>
                
                <!-- Existing Questions List -->
                <div v-if="form.questions.length > 0" class="space-y-4 mb-8">
                    <div 
                        v-for="(question, qIndex) in form.questions" 
                        :key="question.id"
                        class="bg-[#0a0e1a]/30 border border-white/5 rounded-2xl p-5 hover:border-white/10 transition-colors"
                    >
                        <div class="flex justify-between items-start mb-4">
                            <span class="text-[12px] text-blue-400 font-bold uppercase tracking-wider bg-blue-500/10 px-3 py-1 rounded-full border border-blue-500/20">Question {{ qIndex + 1 }}</span>
                            <button 
                                type="button"
                                @click="removeQuestion(qIndex)"
                                class="text-slate-400 hover:text-rose-500 hover:bg-rose-500/10 px-3 py-1 rounded-lg text-[11px] font-bold uppercase transition-all"
                            >
                                Remove
                            </button>
                        </div>
                        <p class="text-[15px] font-semibold text-slate-200 mb-5 pl-2">{{ question.question }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pl-2">
                            <div 
                                v-for="(option, oIndex) in question.options" 
                                :key="oIndex"
                                :class="[
                                    'border rounded-xl px-4 py-3 text-[13px] font-medium transition-colors flex items-center justify-between',
                                    question.correct_answer === oIndex ? 'bg-emerald-500/10 border-emerald-500/30' : 'bg-white/5 border-white/5'
                                ]"
                            >
                                <div>
                                    <span class="text-slate-500 font-mono mr-3">{{ getCorrectOptionLabel(oIndex) }}.</span>
                                    <span :class="question.correct_answer === oIndex ? 'text-emerald-400' : 'text-slate-300'">
                                        {{ option }}
                                    </span>
                                </div>
                                <span v-if="question.correct_answer === oIndex" class="flex-shrink-0 w-5 h-5 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-500 text-xs font-bold border border-emerald-500/30">✓</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div v-else class="bg-[#0a0e1a]/30 border border-dashed border-white/10 rounded-2xl text-slate-500 text-center py-10 mb-8 flex flex-col items-center justify-center">
                    <span class="text-3xl mb-3">👻</span>
                    <span class="text-[13px] font-medium">No questions added yet. Construct your quiz below!</span>
                </div>

                <!-- Add New Question Module -->
                <div class="bg-[#0a0e1a]/50 rounded-2xl p-6 border border-white/5">
                    <h4 class="text-[14px] font-bold text-slate-300 mb-6 flex items-center gap-2">
                        <span class="text-blue-500 text-lg">✚</span> Build New Question
                    </h4>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Question Text <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                v-model="newQuestion.question"
                                class="w-full px-4 py-3 bg-[#161d2e] border border-white/10 rounded-xl text-slate-200 text-[14px] font-medium focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                                placeholder="What is the color of the sky?"
                            >
                        </div>
                        
                        <div>
                            <label class="flex text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-4 items-center justify-between">
                                <span>Answers <span class="text-rose-500">*</span></span>
                                <span class="text-emerald-500">Select correct option toggle</span>
                            </label>
                            <div class="space-y-3">
                                <div 
                                    v-for="(option, index) in newQuestion.options" 
                                    :key="index"
                                    class="flex items-center gap-3 relative"
                                >
                                    <button 
                                        type="button"
                                        @click="updateCorrectAnswer(index)"
                                        :class="[
                                            'w-10 h-10 rounded-lg flex items-center justify-center text-[12px] font-bold uppercase transition-all shrink-0',
                                            newQuestion.correct_answer === index ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/30 border border-emerald-500' : 'bg-[#161d2e] text-slate-500 hover:text-slate-300 border border-white/10 hover:border-slate-500'
                                        ]"
                                        :title="newQuestion.correct_answer === index ? 'Correct Answer' : 'Mark as Correct Answer'"
                                    >
                                        {{ newQuestion.correct_answer === index ? '✓' : getCorrectOptionLabel(index) }}
                                    </button>
                                    <input 
                                        type="text" 
                                        v-model="newQuestion.options[index]"
                                        class="flex-1 bg-[#161d2e] border border-white/10 rounded-lg px-4 py-2.5 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                                        :placeholder="`Enter Option ${getCorrectOptionLabel(index)}`"
                                    >
                                </div>
                            </div>
                        </div>
                        
                        <div class="pt-4 flex justify-end">
                            <button 
                                type="button"
                                @click="addQuestion"
                                :disabled="!newQuestion.question.trim()"
                                class="px-6 py-2.5 bg-[#161d2e] text-blue-400 hover:text-white border border-blue-500/30 hover:bg-blue-600 rounded-xl text-[13px] font-bold uppercase tracking-wider transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                            >
                                <span>Add to Quiz</span> →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
        </form>
    </AdminLayout>
</template>
