(function() {
    // 所有带data-url的卡片设置鼠标指针
    document.querySelectorAll('[data-url]').forEach(el => el.style.cursor = 'pointer');

    // AI对话功能
    const chatPanel = document.getElementById('chatPanel');
    const toggleBtn = document.getElementById('chatToggleBtn');
    const closeBtn = document.getElementById('closeChatBtn');
    const sendBtn = document.getElementById('sendBtn');
    const userInput = document.getElementById('userInput');
    const chatMessages = document.getElementById('chatMessages');

    if (toggleBtn && chatPanel) {
        toggleBtn.addEventListener('click', () => {
            chatPanel.classList.toggle('show');
        });
    }

    if (closeBtn && chatPanel) {
        closeBtn.addEventListener('click', () => {
            chatPanel.classList.remove('show');
        });
    }

    function addMessage(text, sender) {
        if (!chatMessages) return;
        const msgDiv = document.createElement('div');
        msgDiv.classList.add('message', sender === 'user' ? 'user-message' : 'ai-message');
        msgDiv.textContent = text;
        chatMessages.appendChild(msgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // ========== 流浪动物专业知识库 ==========
    const strayAnimalKnowledge = [
        { keywords: ['发现流浪', '遇到流浪', '看到流浪', '路边有', '小区有'], response: '遇到流浪动物，请先保持安全距离观察...' },
        { keywords: ['怎么救助', '如何救助', '救助步骤'], response: '流浪动物救助四步走：1) 判断是否流浪...' },
        { keywords: ['生病', '受伤', '皮肤病', '口炎', '鼻支', '猫瘟', '犬瘟'], response: '流浪动物常见疾病包括：皮肤病...' },
        { keywords: ['狂犬病', '抓伤', '咬伤', '被猫抓', '被狗咬'], response: '⚠️ 如果不慎被流浪动物抓伤或咬伤...' },
        { keywords: ['喂什么', '猫粮', '狗粮', '投喂', '喂食'], response: '投喂流浪动物要注意：避免长期固定投喂...' },
        { keywords: ['冬天', '夏天', '避暑', '保暖'], response: '流浪动物生存艰难：冬天存活率不足30%...' },
        { keywords: ['绝育', 'TNR', '剪耳', '节育', '控制数量'], response: 'TNR（抓捕-绝育-放归）是国际公认控制流浪动物数量的最有效方法！' },
        { keywords: ['多少只', '数量', '统计', '数据'], response: '根据2021年数据：中国流浪猫约5300万只，流浪狗约4000万只...' },
        { keywords: ['遗弃', '抛弃', '扔', '不要了'], response: '遗弃宠物是不负责任的行为，也是流浪动物产生的首要原因...' },
        { keywords: ['虐待', '打猫', '打狗', '举报'], response: '如发现虐待动物行为，请：1) 确保自身安全...' },
        { keywords: ['购买', '买猫', '买狗', '后院'], response: '强烈建议领养代替购买！' },
        { keywords: ['小奶猫', '小奶狗', '幼崽', '小猫咪'], response: '发现幼崽不要急着带走！猫妈妈可能只是去找食物...' }
    ];

    function fallbackResponse(text) {
        const lower = text.toLowerCase();
        for (let item of strayAnimalKnowledge) {
            for (let keyword of item.keywords) {
                if (lower.includes(keyword)) {
                    return item.response;
                }
            }
        }
        if (lower.includes('领养')) return '领养需要填写申请表、家访和签订协议。';
        if (lower.includes('捐赠') || lower.includes('捐')) return '感谢您的爱心！';
        if (lower.includes('志愿')) return '欢迎加入志愿者！';
        if (lower.includes('救助') || lower.includes('受伤')) return '如发现受伤流浪动物，请联系我们。';
        return '您可以问我关于流浪动物救助、健康、喂养、绝育等问题~';
    }

    async function handleSend() {
        if (!userInput || !chatMessages) return;
        const text = userInput.value.trim();
        if (!text) return;
        addMessage(text, 'user');
        userInput.value = '';

        const loadingMsg = document.createElement('div');
        loadingMsg.classList.add('message', 'ai-message');
        loadingMsg.textContent = '🐾 思考中...';
        chatMessages.appendChild(loadingMsg);

        setTimeout(() => {
            const aiReply = fallbackResponse(text);
            chatMessages.removeChild(loadingMsg);
            addMessage(aiReply, 'ai');
        }, 500);
    }

    if (sendBtn) sendBtn.addEventListener('click', handleSend);
    if (userInput) {
        userInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') handleSend();
        });
    }

    // 滚动进度条
    const progressBar = document.getElementById('scrollProgress');
    window.addEventListener('scroll', () => {
        if (!progressBar) return;
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        progressBar.style.width = scrolled + '%';
    });

})();

// ========== 全局用户状态管理（修复版：不报错、能跳转） ==========
let currentUser = null;

// 初始化用户状态（兼容 user 和 currentUser）
(function initUserState() {
    const savedUser = localStorage.getItem('user') || localStorage.getItem('currentUser');
    console.log('initUserState - savedUser:', savedUser ? 'found' : 'not found');
    if (savedUser) {
        try {
            currentUser = JSON.parse(savedUser);
            console.log('initUserState - currentUser:', currentUser);
            console.log('initUserState - avatar:', currentUser.avatar ? 'found' : 'not found');
            // 如果使用的是新的 'user' key，同步到 'currentUser'
            if (!localStorage.getItem('currentUser')) {
                localStorage.setItem('currentUser', savedUser);
            }
            updateUIForLoggedInUser();
        } catch (e) {
            console.error('initUserState error:', e);
            localStorage.removeItem('user');
            localStorage.removeItem('currentUser');
        }
    }
})();

// 管理员配置
const ADMIN_ACCOUNT = "admin";
const ADMIN_PASSWORD = "admin123";

// ========== 登录模态框 ==========
function showLoginModal() {
    const modal = document.getElementById('authModal');
    if (modal) {
        modal.style.display = 'block';
        modal.classList.add('show');
        showLoginForm();
    }
}

function closeModal() {
    const modal = document.getElementById('authModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('show');
    }
}

function showLoginForm() {
    const login = document.getElementById('loginForm');
    const reg = document.getElementById('registerForm');
    if (login) login.style.display = 'block';
    if (reg) reg.style.display = 'none';
}

function showRegisterForm() {
    const login = document.getElementById('loginForm');
    const reg = document.getElementById('registerForm');
    if (login) login.style.display = 'none';
    if (reg) reg.style.display = 'block';
}

// ========== 登录（修复：能跳转！）==========
function handleLogin() {
    const nick = document.getElementById('loginNickname')?.value.trim();
    const pwd = document.getElementById('loginPassword')?.value;

    if (!nick || !pwd) {
        alert('请输入账号密码');
        return;
    }

    // 管理员登录 → 跳转到后台管理系统
    if (nick === ADMIN_ACCOUNT && pwd === ADMIN_PASSWORD) {
        window.location.href = '/admin/login.php';
        return;
    }

    // 普通用户登录
    const users = JSON.parse(localStorage.getItem('users') || '[]');
    const user = users.find(u => u.nickname === nick && u.password === pwd);

    if (user) {
        currentUser = user;
        localStorage.setItem('currentUser', JSON.stringify(user));
        closeModal();
        updateUIForLoggedInUser();
        alert(`欢迎回来，${user.nickname}！`);
    } else {
        alert('账号或密码错误');
    }
}

// ========== 注册 ==========
function handleRegister() {
    const nick = document.getElementById('regNickname')?.value.trim();
    const pwd = document.getElementById('regPassword')?.value;
    const confirm = document.getElementById('regConfirmPassword')?.value;

    if (!nick || !pwd || pwd !== confirm) {
        alert('输入不合法');
        return;
    }

    const users = JSON.parse(localStorage.getItem('users') || '[]');
    if (users.some(u => u.nickname === nick)) {
        alert('昵称已存在');
        return;
    }

    const user = { id: Date.now() + '', nickname: nick, password: pwd, avatar: '🐶', role: 'user' };
    users.push(user);
    localStorage.setItem('users', JSON.stringify(users));
    localStorage.setItem('currentUser', JSON.stringify(user));
    currentUser = user;
    closeModal();
    updateUIForLoggedInUser();
    alert('注册成功！');
}

// ========== UI 更新 ==========
function updateUIForLoggedInUser() {
    console.log('updateUIForLoggedInUser called, currentUser:', currentUser ? 'exists' : 'null');
    const loginBtn = document.getElementById('loginRegisterBtn');
    const profileBtn = document.getElementById('userProfileBtn');
    const nameEl = document.getElementById('headerUserName');
    const avatarEl = document.getElementById('headerAvatar');
    
    console.log('avatarEl:', avatarEl ? 'found' : 'not found');

    if (currentUser) {
        if (loginBtn) loginBtn.style.display = 'none';
        if (profileBtn) profileBtn.style.display = 'block';
        if (nameEl) nameEl.innerText = currentUser.nickname || currentUser.username || '用户';
        
        // 更新头像
        console.log('Updating avatar, currentUser.avatar:', currentUser.avatar ? 'exists' : 'not found');
        if (avatarEl) {
            if (currentUser.avatar) {
                if (currentUser.avatar.startsWith('data:image')) {
                    // 如果是图片数据
                    console.log('Setting image avatar');
                    avatarEl.innerHTML = `<img src="${currentUser.avatar}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
                } else {
                    // 如果是emoji
                    console.log('Setting emoji avatar:', currentUser.avatar);
                    avatarEl.textContent = currentUser.avatar;
                }
            } else {
                // 默认头像
                console.log('Setting default avatar');
                avatarEl.textContent = '🐕';
            }
        }
    } else {
        if (loginBtn) loginBtn.style.display = 'block';
        if (profileBtn) profileBtn.style.display = 'none';
        if (avatarEl) avatarEl.textContent = '🐕';
    }
}

// ========== 退出 ==========
function logout() {
    currentUser = null;
    localStorage.removeItem('user');
    localStorage.removeItem('currentUser');
    updateUIForLoggedInUser();
    alert('已退出登录');
}

// ========== 下拉菜单 ==========
function toggleUserDropdown() {
    const menu = document.getElementById('userDropdown');
    if (menu) menu.classList.toggle('show');
}

// ========== 页面跳转 ==========
function jumpToPage(el) {
    const url = el.dataset.url;
    if (url) window.location.href = url;
}

// 点击外部关闭下拉
window.addEventListener('click', function(e) {
    if (!e.target.closest('.user-menu')) {
        const menu = document.getElementById('userDropdown');
        if (menu) menu.classList.remove('show');
    }
});

// 初始化
document.addEventListener('DOMContentLoaded', function() {
    updateUIForLoggedInUser();
    console.log('用户系统已加载 ✅');
});