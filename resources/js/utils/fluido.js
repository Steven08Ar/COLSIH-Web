/**
 * Adapta un tamaño de letra definido para escritorio ("45px") a pantallas pequeñas.
 * Desde 768px de ancho se ve igual que el original; por debajo se reduce de forma proporcional.
 * Los tamaños de 18px o menos, o en otras unidades, se devuelven sin cambios.
 */
export function fluido(size, factor = 1) {
    if (!size) return size;
    const match = /^(\d+(?:\.\d+)?)px$/.exec(String(size).trim());
    if (!match) return factor === 1 ? size : `calc(${size} * ${factor})`;

    const px = Number(match[1]) * factor;
    if (px <= 18) return `${Math.max(px, factor === 1 ? px : 15)}px`;

    const min = Math.max(18, Math.round(px * 0.58));
    return `clamp(${min}px, ${((px / 768) * 100).toFixed(2)}vw, ${px}px)`;
}
