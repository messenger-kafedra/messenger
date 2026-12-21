export type ReactionType = 'heart' | 'thumbup'

export interface MessageReaction {
  type: ReactionType
  count: number
}

export interface MessageReply {
  author: string
  text: string
}

export interface Message {
  id: number
  text?: string
  imageUrl?: string
  time: string
  isOwn: boolean
  isRead?: boolean
  replyTo?: MessageReply
  reactions?: MessageReaction[]
}
