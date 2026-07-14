import { useEffect, useState } from 'react';
import { DragDropContext, Draggable, Droppable, DropResult } from '@hello-pangea/dnd';
import { api } from '../api/client';

const STAGES = [
  'applied', 'screening', 'hr_interview', 'user_interview',
  'technical_test', 'offering', 'medical_checkup', 'hiring', 'join', 'rejected',
];

interface Candidate {
  id: string;
  name: string;
  email: string;
  vacancy: { position: string };
}

type Board = Record<string, Candidate[]>;

export default function CandidatePipeline() {
  const [board, setBoard] = useState<Board>({});
  const [loading, setLoading] = useState(true);

  function load() {
    api.get('/candidates/pipeline').then((res) => {
      setBoard(res.data);
      setLoading(false);
    });
  }

  useEffect(load, []);

  async function onDragEnd(result: DropResult) {
    const { source, destination, draggableId } = result;
    if (!destination || source.droppableId === destination.droppableId) return;

    // Optimistic UI update, then persist — this single call drives dashboard,
    // history, notifications, and KPI recalculation on the backend (Modul 3).
    setBoard((prev) => {
      const next = { ...prev };
      const moved = next[source.droppableId].find((c) => c.id === draggableId)!;
      next[source.droppableId] = next[source.droppableId].filter((c) => c.id !== draggableId);
      next[destination.droppableId] = [...(next[destination.droppableId] || []), moved];
      return next;
    });

    try {
      await api.patch(`/candidates/${draggableId}/move-stage`, { to_stage: destination.droppableId });
    } catch {
      load(); // revert to server state if the move was rejected (e.g. validation)
    }
  }

  if (loading) return <p>Memuat pipeline...</p>;

  return (
    <div>
      <h2>Candidate Pipeline</h2>
      <p style={{ color: '#6b7280', fontSize: 13, marginTop: -8 }}>
        Geser kartu kandidat antar kolom untuk mengubah status — dashboard, history, dan notifikasi terkait ter-update
        otomatis.
      </p>
      <DragDropContext onDragEnd={onDragEnd}>
        <div className="kanban">
          {STAGES.map((stage) => (
            <Droppable droppableId={stage} key={stage}>
              {(provided) => (
                <div className="kanban-col" ref={provided.innerRef} {...provided.droppableProps}>
                  <h3>
                    {stage.replace('_', ' ')} ({board[stage]?.length || 0})
                  </h3>
                  {(board[stage] || []).map((c, index) => (
                    <Draggable draggableId={c.id} index={index} key={c.id}>
                      {(dragProvided) => (
                        <div
                          className="kanban-card"
                          ref={dragProvided.innerRef}
                          {...dragProvided.draggableProps}
                          {...dragProvided.dragHandleProps}
                        >
                          <strong>{c.name}</strong>
                          <div style={{ color: '#6b7280' }}>{c.vacancy?.position}</div>
                        </div>
                      )}
                    </Draggable>
                  ))}
                  {provided.placeholder}
                </div>
              )}
            </Droppable>
          ))}
        </div>
      </DragDropContext>
    </div>
  );
}
