// AI宠物助手 - 全局聊天功能
(function() {
    // 配置信息
    const API_KEY = "4d8d2c5a-3b5c-4695-a45a-f5f0eb0364e6";
    const ENDPOINT_ID = "ep-m-20260325193852-tmjd9";
    const API_URL = "https://ark.cn-beijing.volces.com/api/v3/chat/completions";
    
    // 缓存元素引用
    let floatBtn, chatWindow, sendBtn, msgInput, chatBody;
    let isInitialized = false;
    let messageHistory = [];
    
    // 初始化AI聊天
    function initAIChat() {
        if (isInitialized) return;
        
        // 创建DOM元素
        createChatElements();
        
        // 绑定事件
        bindEvents();
        
        isInitialized = true;
        console.log('AI宠物助手已初始化');
    }
    
    // 创建聊天界面元素
    function createChatElements() {
        // 创建悬浮按钮
        floatBtn = document.createElement('div');
        floatBtn.id = 'doubaoFloatBtn';
        floatBtn.innerHTML = '🐾';
        document.body.appendChild(floatBtn);
        
        // 创建聊天窗口
        chatWindow = document.createElement('div');
        chatWindow.id = 'chatWindow';
        chatWindow.innerHTML = `
            <div class="chat-header">AI宠物助手</div>
            <div class="chat-body" id="chatBody"></div>
            <div class="chat-input">
                <input type="text" id="msgInput" placeholder="问我宠物问题...">
                <button id="sendBtn">发送</button>
            </div>
        `;
        document.body.appendChild(chatWindow);
        
        // 获取子元素引用
        chatBody = document.getElementById('chatBody');
        sendBtn = document.getElementById('sendBtn');
        msgInput = document.getElementById('msgInput');
        
        // 添加欢迎消息
        addMessage('你好！我是AI宠物助手，可以帮您解答宠物饲养、领养、健康护理等问题。', false);
    }
    
    // 绑定事件
    function bindEvents() {
        // 悬浮按钮点击
        floatBtn.addEventListener('click', () => {
            const isVisible = chatWindow.style.display === 'flex';
            chatWindow.style.display = isVisible ? 'none' : 'flex';
            if (!isVisible) {
                msgInput.focus();
            }
        });
        
        // 发送按钮点击
        sendBtn.addEventListener('click', handleSend);
        
        // 回车发送
        msgInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') handleSend();
        });
        
        // 点击外部关闭
        document.addEventListener('click', (e) => {
            if (chatWindow.style.display === 'flex' && 
                !chatWindow.contains(e.target) && 
                !floatBtn.contains(e.target)) {
                chatWindow.style.display = 'none';
            }
        });
    }
    
    // 处理发送
    async function handleSend() {
        const text = msgInput.value.trim();
        if (!text) return;
        
        // 添加用户消息
        addMessage(text, true);
        msgInput.value = '';
        
        // 显示加载状态
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'message ai-msg loading';
        loadingDiv.innerHTML = '<span class="loading-dots">思考中<span>.</span><span>.</span><span>.</span></span>';
        chatBody.appendChild(loadingDiv);
        chatBody.scrollTop = chatBody.scrollHeight;
        
        // 发送到AI
        const reply = await sendToAI(text);
        
        // 移除加载状态并显示回复
        loadingDiv.remove();
        addMessage(reply, false);
    }
    
    // 添加消息到聊天窗口
    function addMessage(text, isUser) {
        const div = document.createElement('div');
        div.className = `message ${isUser ? 'user-msg' : 'ai-msg'}`;
        
        // 使用innerHTML支持简单的格式化
        if (!isUser) {
            // AI消息支持换行和链接
            div.innerHTML = text
                .replace(/\n/g, '<br>')
                .replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" style="color:#8B5A2B;text-decoration:underline;">$1</a>');
        } else {
            div.textContent = text;
        }
        
        chatBody.appendChild(div);
        chatBody.scrollTop = chatBody.scrollHeight;
        
        // 保存到历史记录
        messageHistory.push({ text, isUser, time: new Date() });
    }
    
    // 发送到AI
    async function sendToAI(message) {
        try {
            // 使用AbortController设置超时
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 15000); // 15秒超时
            
            const res = await fetch(API_URL, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Authorization": "Bearer " + API_KEY
                },
                signal: controller.signal,
                body: JSON.stringify({
                    model: ENDPOINT_ID,
                    messages: [
                        {
                            role: "system",
                            content: "你是专业宠物领养助手，回答简洁友好，只围绕宠物饲养、领养、健康护理回答。回答要简短精炼，控制在100字以内。"
                        },
                        { role: "user", content: message }
                    ],
                    temperature: 0.7,
                    max_tokens: 200
                })
            });
            
            clearTimeout(timeoutId);
            
            if (!res.ok) {
                throw new Error('API请求失败: ' + res.status);
            }
            
            const data = await res.json();
            return data.choices?.[0]?.message?.content || "暂时无法回答，请稍后再试";
        } catch (e) {
            console.error('AI请求错误:', e);
            if (e.name === 'AbortError') {
                return "请求超时，请检查网络后重试";
            }
            return "服务暂时不可用，请稍后再试";
        }
    }
    
    // DOM加载完成后初始化
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAIChat);
    } else {
        initAIChat();
    }
})();
