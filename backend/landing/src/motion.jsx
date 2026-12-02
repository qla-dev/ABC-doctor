import { motion, useReducedMotion } from 'motion/react';

export function Reveal({ as: Element = motion.div, delay = 0, direction = 'up', ...props }) {
  const reduced = useReducedMotion();
  const offset = direction === 'up' ? { y: 24 } : { x: direction === 'left' ? -24 : 24 };

  return (
    <Element
      initial={reduced ? false : { opacity: 0, ...offset }}
      whileInView={{ opacity: 1, x: 0, y: 0 }}
      viewport={{ once: true, amount: 0.17 }}
      transition={{ duration: reduced ? 0 : 0.55, delay: reduced ? 0 : delay, ease: [0.22, 1, 0.36, 1] }}
      {...props}
    />
  );
}
