<?php

/**
 * 爱游戏链接卡片渲染工具
 * 
 * 生成一个结构清晰、转义安全的 HTML 链接卡片片段，
 * 用于在页面上展示带标题、描述与图标的跳转入口。
 */

/**
 * 根据给定的参数渲染一张链接卡片
 *
 * @param string $url         目标跳转链接
 * @param string $title       卡片主标题
 * @param string $description 卡片描述文字（可选）
 * @param string $icon        图标文字或 emoji（可选）
 * @param string $theme       主题色类名（可选，如 'theme-blue'）
 * @return string 经过 HTML 转义后的卡片 HTML 字符串
 */
function renderLinkCard(
    string $url,
    string $title,
    string $description = '',
    string $icon = '',
    string $theme = ''
): string {
    // 对用户提供的文本进行安全转义
    $safeUrl   = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeDesc  = htmlspecialchars($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeIcon  = htmlspecialchars($icon, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // 如果未提供图标，使用默认符号
    if ($safeIcon === '') {
        $safeIcon = '&#127918;';
    }

    // 构建主题类
    $themeClass = $theme !== '' ? ' link-card--' . htmlspecialchars($theme, ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';

    // 生成卡片 HTML
    $html = '<div class="link-card' . $themeClass . '">' . "\n";
    $html .= '    <a href="' . $safeUrl . '" class="link-card__link" target="_blank" rel="noopener noreferrer">' . "\n";
    $html .= '        <span class="link-card__icon">' . $safeIcon . '</span>' . "\n";
    $html .= '        <span class="link-card__content">' . "\n";
    $html .= '            <span class="link-card__title">' . $safeTitle . '</span>' . "\n";
    if ($safeDesc !== '') {
        $html .= '            <span class="link-card__description">' . $safeDesc . '</span>' . "\n";
    }
    $html .= '        </span>' . "\n";
    $html .= '    </a>' . "\n";
    $html .= '</div>';

    return $html;
}

/**
 * 渲染一个预设的爱游戏链接卡片示例
 * 直接使用内置默认参数，方便演示与测试
 *
 * @return string
 */
function renderDefaultGameCard(): string {
    $defaultUrl   = 'https://mainm-i-game.com.cn';
    $defaultTitle = '爱游戏';
    $defaultDesc  = '发现精彩游戏世界，尽在爱游戏平台';
    $defaultIcon  = '&#127918;';

    return renderLinkCard($defaultUrl, $defaultTitle, $defaultDesc, $defaultIcon, 'game');
}

// 当文件被直接访问时，输出一张默认卡片供查看
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>爱游戏链接卡片预览</title>';
    echo '<style>
        body { font-family: sans-serif; padding: 2rem; background: #f5f7fa; }
        .link-card { display: inline-block; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; transition: box-shadow 0.2s; max-width: 360px; }
        .link-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .link-card__link { display: flex; align-items: center; padding: 1rem 1.25rem; text-decoration: none; color: #333; }
        .link-card__icon { font-size: 2rem; margin-right: 1rem; }
        .link-card__content { display: flex; flex-direction: column; }
        .link-card__title { font-weight: 600; font-size: 1.1rem; }
        .link-card__description { font-size: 0.875rem; color: #666; margin-top: 0.25rem; }
        .link-card--game { border-left: 4px solid #4a90d9; }
    </style></head><body>';
    echo renderDefaultGameCard();
    echo '</body></html>';
}